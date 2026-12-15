<?php

namespace App\Exports\Harian;

use App\Models\Pendaftaran;
use App\Models\Tandatangan;
use App\Models\Jenis;
use App\Models\Kodepenerbitan;
use App\Models\Ttd;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\DB;
use App\Utils;

class KendaraanExport implements FromView
{
    use Exportable;
    protected $tgl;
    private $utils;

    public function __construct(string $tgl)
    {
        $this->tgl = $this->tgl;
        $this->utils = new Utils();
    }

    public function view(): View
    {
        $tglcetak = date('Y-m-d', strtotime($this->tgl));
        $tglcreate = date_create($this->tgl);

        $hari = $this->utils->hari(date_format($tglcreate, "D"));

        $tglprint = $hari . ', ' . $this->utils->tgl_indo($tglcetak);

        $kendaraan  = Pendaftaran::select('pendaftarans.noantrian','identitaskendaraans.nouji', 'identitaskendaraans.noregistrasikendaraan','identitaskendaraans.merek','identitaskendaraans.tipe','identitaskendaraans.norangka','identitaskendaraans.nomesin','identitaskendaraans.thpembuatan','identitaskendaraans.bahanbakar', 'identitaskendaraans.nama','identitaskendaraans.alamat', 'datapengujian.statuspenerbitan', 'identitaskendaraans.subjenis', 'datakendaraans.jbb', 'identitaskendaraans.jenis', 'identitaskendaraans.model', 'kodepenerbitans.keterangan', 'laikjalan.statuslulusuji', 'peruntukan', 'datapengujian.nokendalikartu')->leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->leftJoin('datakendaraans', 'datakendaraans.identitaskendaraan_id', 'identitaskendaraans.id')->leftJoin('kodepenerbitans', 'kodepenerbitans.id', '=', 'pendaftarans.kodepenerbitans_id')->leftJoin('laikjalan', 'laikjalan.pendaftaran_id', '=', 'pendaftarans.id')->leftJoin('datapengujian','datapengujian.idx','pendaftarans.idx')->where('tglpendaftaran', $this->tgl)->orderBy('pendaftarans.noantrian', 'ASC')->get();
        $umum       = Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('peruntukan', 'Umum')->count();
        $tidakumum  = Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('peruntukan', 'Tidak Umum')->count();
        $lulus      = Pendaftaran::leftJoin('laikjalan', 'laikjalan.pendaftaran_id', '=', 'pendaftarans.id')->where('tglpendaftaran', $this->tgl)->whereIn('kodepenerbitans_id', ['1', '2','3','4', '5', '6'])->where('statuslulusuji', '1')->count();
        $tidaklulus = Pendaftaran::leftJoin('laikjalan', 'laikjalan.pendaftaran_id', '=', 'pendaftarans.id')->where('tglpendaftaran', $this->tgl)->whereIn('kodepenerbitans_id', ['1', '2','3','4', '5', '6'])->where('statuslulusuji', '0')->count();

        $pemakaianbuku = array(
            'baru'   => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->where('tglpendaftaran', $this->tgl)->whereIn('kodepenerbitans_id', ['1', '2', '5', '6'])->where('nokendalikartu', '!=','')->count(),
            'perpanjangan'   => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->where('tglpendaftaran', $this->tgl)->where('kodepenerbitans_id', '2')->where('nokendalikartu','')->count(),
            'rusak'  => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->where('tglpendaftaran', $this->tgl)->where('kodepenerbitans_id', '3')->where('nokendalikartu', '!=','')->count(),
            'hilang' => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->where('tglpendaftaran', $this->tgl)->where('kodepenerbitans_id', '4')->where('nokendalikartu', '!=','')->count(),
        );

        // $jeniskendaraan = Jenis::all();
        $totaljenis = array(
            'mobil1' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL PENUMPANG SEDAN')->count(),
            'mobil2' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL PENUMPANG BUKAN SEDAN')->count(),
            'mobil3' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL BUS KECIL')->count(),
            'mobil4' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL BUS SEDANG')->count(),
            'mobil5' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL BUS BESAR')->count(),
            'mobil6' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL BUS MAXI')->count(),
            'mobil7' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL BUS GANDENG')->count(),
            'mobil8' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL BUS TEMPEL')->count(),
            'mobil9' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL BUS TINGKAT')->count(),
            'mobil10' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'PICK UP')->count(),
            'mobil11' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'DOUBLE CABIN')->count(),
            'mobil12' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'LIGHT TRUCK')->count(),
            'mobil13' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'DUMP TRUCK')->count(),
            'mobil14' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'LOST BAK')->count(),
            'mobil15' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'CAR CARRIER')->count(),
            'mobil16' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'PICK UP BOX')->count(),
            'mobil17' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'PICK UP RANGKA')->count(),
            'mobil18' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'LIGHT TRUCK BOX')->count(),
            'mobil19' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'BLIND VAN')->count(),
            'mobil20' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'DELIVERY VAN')->count(),
            'mobil21' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL TANGKI')->count(),
            'mobil22' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MOBIL PENARIK')->count(),
            'mobil23' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KERETA GANDENG BAK TERBUKA')->count(),
            'mobil24' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KERETA GANDENG BAK TERTUTUP')->count(),
            'mobil25' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KERETA GANDENG TANGKI')->count(),
            'mobil26' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KERETA TEMPELAN BAK TERBUKA')->count(),
            'mobil27' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KERETA TEMPELAN BAK TERTUTUP')->count(),
            'mobil28' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KERETA TEMPELAN TANGKI')->count(),
            'mobil29' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN BARANG BAK MUATAN TERBUKA')->count(),
            'mobil30' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN BARANG BAK MUATAN TERTUTUP')->count(),
            'mobil31' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN PENUMPANG')->count(),
            'mobil32' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN BARANG TANGKI')->count(),
            'mobil33' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'AMBULANCE')->count(),
            'mobil34' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'DAMKAR')->count(),
            'mobil35' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'ARM ROLL')->count(),
            'mobil36' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'DEREK')->count(),
            'mobil37' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'FLAT DECK')->count(),
            'mobil38' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'MIXER')->count(),
            'mobil39' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $this->tgl)->where('model', 'CONCRETEPUMP')->count(),
        );

        $jenispelayanan = kodepenerbitan::all();

        $pelayanan = array();
        foreach ($jenispelayanan as $data) {
            $arr = array(
                'jenispelayanan'  => $data->keterangan,
                'jumlah' => Pendaftaran::leftJoin('kodepenerbitans', 'kodepenerbitans.id', '=', 'pendaftarans.kodepenerbitans_id')->where('tglpendaftaran', $this->tgl)->where('keterangan', $data->keterangan)->count(),
            );
            array_push($pelayanan, $arr);
        }

        $ttd = Ttd::leftjoin('users', 'users.uuid', 'tandatangan.user_id')->where('tandatangan.name', 'Laporan')->first();
        return view('exports.harian.kendaraan', ['kendaraan' => $kendaraan, 'tglprint' => $tglprint, 'umum' => $umum, 'tidakumum' => $tidakumum, 'lulus' => $lulus, 'tidaklulus' => $tidaklulus, 'jenis' => $totaljenis, 'jenispelayanan' => $pelayanan, 'pemakaianbuku' => $pemakaianbuku, 'ttd' => $ttd]);
    }
}
