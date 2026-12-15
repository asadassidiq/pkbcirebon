<?php

namespace App\Exports\Bulanan;

use App\Models\Pendaftaran;
use App\Models\TamanKendaraan;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Utils;

class jenisExport implements FromView
{
    use Exportable;
    protected $tgl,$kode,$ket;
    private $utils;

    public function __construct(string $tgl, string $kode, string $ket)
    {
        $this->tgl = $tgl;
        $this->kode = $kode;
        $this->ket = $ket;
        $this->utils = new Utils();
    }

    public function view(): View
    {
        $tglcetak = date('Y-m-d', strtotime($this->tgl));
        $tglcreate = date_create($this->tgl);
        $bulan = date_format($tglcreate, "m");
        $tahun = date_format($tglcreate, "Y");
        $tglprint = $this->utils->bulan($bulan).' '.$tahun;
        $tgl = Pendaftaran::select('tglpendaftaran')->whereMonth('tglpendaftaran', $bulan)->whereYear('tglpendaftaran', $tahun)->groupBy('tglpendaftaran')->where('kodepenerbitans_id',$this->kode)->get();
        $data = array();
        foreach ($tgl as $dt) {
            $date = date_create($dt->tglpendaftaran);
            $date = date_format($date, "d-m-Y");
            $kwbusblm = TamanKendaraan::where('tanggal', '<', $dt->tglpendaftaran)->orderBy('tanggal','DESC')->first();
            $kwbu = TamanKendaraan::where('tanggal', $dt->tglpendaftaran)->first();
            if($kwbu){
                $kwbu = $kwbu->total;
            }else{
                $kwbu = '';
            }
            if($kwbusblm){
                $kwbusblm = $kwbusblm->total;
            }else{
                $kwbusblm = '';
            }
            $arr = array(
                'tgl'  => $date,
                'kwbusblm' => $kwbusblm,
                'kwbu' => $kwbu,
                'mobil1' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL PENUMPANG SEDAN')->count(),
                'mobil2' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL PENUMPANG BUKAN SEDAN')->count(),
                'mobil3' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL BUS KECIL')->count(),
                'mobil4' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL BUS SEDANG')->count(),
                'mobil5' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL BUS BESAR')->count(),
                'mobil6' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL BUS MAXI')->count(),
                'mobil7' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL BUS GANDENG')->count(),
                'mobil8' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL BUS TEMPEL')->count(),
                'mobil9' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL BUS TINGKAT')->count(),
                'mobil10' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%PICKUP%')->count(),
                'mobil11' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%DOUBLE CABIN%')->count(),
                'mobil12' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%LIGHT TRUCK%')->count(),
                'mobil13' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%DUMP TRUCK%')->count(),
                'mobil14' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%LOST BAK%')->count(),
                'mobil15' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%CAR CARRIER%')->count(),
                'mobil16' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%PICK UP BOX%')->count(),
                'mobil17' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%PICK UP RANGKA%')->count(),
                'mobil18' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%LIGHT TRUCK BOX%')->count(),
                'mobil19' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%BLIND VAN%')->count(),
                'mobil20' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%DELIVERY VAN%')->count(),
                'mobil21' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL TANGKI')->count(),
                'mobil22' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'MOBIL PENARIK')->count(),
                'mobil23' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KERETA GANDENG BAK TERBUKA')->count(),
                'mobil24' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KERETA GANDENG BAK TERTUTUP')->count(),
                'mobil25' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KERETA GANDENG TANGKI')->count(),
                'mobil26' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KERETA TEMPELAN BAK TERBUKA')->count(),
                'mobil27' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KERETA TEMPELAN BAK TERTUTUP')->count(),
                'mobil28' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KERETA TEMPELAN TANGKI')->count(),
                'mobil29' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN BARANG BAK MUATAN TERBUKA')->count(),
                'mobil30' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN BARANG BAK MUATAN TERTUTUP')->count(),
                'mobil31' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN PENUMPANG')->count(),
                'mobil32' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('jenis', 'KENDARAAN BERMOTOR RODA TIGA ANGKUTAN BARANG TANGKI')->count(),
                'mobil33' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%AMBULANCE%')->count(),
                'mobil34' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%DAMKAR%')->count(),
                'mobil35' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%ARM ROLL%')->count(),
                'mobil36' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%DEREK%')->count(),
                'mobil37' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%FLAT DECK%')->count(),
                'mobil38' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%MIXER%')->count(),
                'mobil39' => Pendaftaran::leftJoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')->where('tglpendaftaran', $dt->tglpendaftaran)->where('kodepenerbitans_id',$this->kode)->where('subjenis', 'LIKE','%CONCRETEPUMP%')->count(),
            );
            array_push($data, $arr);
        };
        return view('exports.bulanan.jenis', ['tglprint' => $tglprint, 'tglcetak' => $tglcetak, 'data' => $data, 'ket' => $this->ket]);
    }
}
