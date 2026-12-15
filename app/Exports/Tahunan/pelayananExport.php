<?php

namespace App\Exports\Bulanan;

use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Utils;

class pelayananExport implements FromView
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
        $dataKend = array();
        foreach ($bulan as $dt) {
            $arr = array(
                'tgl'  => strtoupper($this->utils->bulan($dt)),
                'lulus' => Pendaftaran::leftJoin('laikjalan', 'laikjalan.pendaftaran_id', '=', 'pendaftarans.id')->where('statuslulusuji', '1')->whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->count(),
                'tidaklulus' => Pendaftaran::leftJoin('laikjalan', 'laikjalan.pendaftaran_id', '=', 'pendaftarans.id')->whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('statuslulusuji', '0')->where('kodepenerbitans_id', '!=', '9')->where('kodepenerbitans_id', '!=', '10')->count(),
                'numasuk' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id', '5')->count(),
                'nukeluar' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id', '9')->count(),
                'ujiulang' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id', '7')->count(),
                'mutasikeluar' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id', '10')->count(),
                'mutasimasuk' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id', '6')->count(),
                'ujipertama' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id','1')->count(),
                'ujiberkala' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id','2')->count(),
                'rubahbentuk' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id','8')->count(),
                'hilang' => Pendaftaran::whereMonth('tglpendaftaran', $dt)->whereYear('tglpendaftaran', $tahun)->where('kodepenerbitans_id','4')->count(),
            );
            array_push($dataKend, $arr);
        };
        return view('exports.tahunan.pelayanan', ['tglprint' => $tglprint, 'tglcetak' => $tglcetak, 'data' => $dataKend]);
    }
}
