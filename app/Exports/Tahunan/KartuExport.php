<?php

namespace App\Exports\Tahunan;

use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Utils;

class KartuExport implements FromView
{
    use Exportable;
    protected $tgl;
    private $utils;

    public function __construct(string $tgl)
    {
        $this->tgl = $tgl;
        $this->utils = new Utils();
    }

    public function view(): View
    {
        $tglcetak = date('Y-m-d', strtotime($this->tgl));
        $tglcreate = date_create($this->tgl);
        $bulan = date_format($tglcreate, "m");
        $tahun = date_format($tglcreate, "Y");
        $tglprint = $tahun;
        $bulan = array('1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12');
        $data = array();
        foreach ($bulan as $dt) {
            $pemakaianbuku = array(
                'tgl'    => strtoupper($this->utils->bulan($dt)),
                'baru'   => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('perso','1')->count(),
                'perpanjangan'   => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('perso','0')->count(),
                'rusak'  => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id', '3')->where('perso', '1')->count(),
                'hilang' => Pendaftaran::leftJoin('datapengujian', 'datapengujian.idx', '=', 'pendaftarans.idx')->whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id', '4')->where('perso', '1')->count(),
            );
            array_push($data, $pemakaianbuku);
        }

        return view('exports.tahunan.kartu', ['tglprint' => $tglprint, 'tglcetak' => $tglcetak, 'data' => $data]);
    }
}
