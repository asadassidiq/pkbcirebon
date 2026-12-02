<?php

namespace App\Repositories;

use App\Traits\RepositoryTrait;
use App\Models\LaikJalan;
use App\Models\Pendaftaran;
use App\Models\PendaftaransOnline;
use App\Models\Datapengujian;
use App\Models\Kepaladinas;
use App\Models\Direktur;
use App\Models\Fotomentah;
use App\Models\Catatan;
use App\Models\Kodewilayah;
use App\Models\Persuratan;
use App\Models\Identitaskendaraan;
use App\Models\UserPKB;
use Intervention\Image\Facades\Image;
// use DB;
use DateTime;
use DateInterval;

class VerifRepository
{
    use RepositoryTrait;

    protected $model, $model1, $modelS, $modelI, $modelP;

    public function __construct(LaikJalan $model, Pendaftaran $model1, Persuratan $modelS, Identitaskendaraan $modelI, PendaftaransOnline $modelP)
    {
        $this->model = $model;
        $this->model1 = $model1;
        $this->modelS = $modelS;
        $this->modelI = $modelI;
        $this->modelP = $modelP;
    }

    public function getAll()
    {

        $data = $this->model1
            ->select('pendaftarans.noantrian', 'pendaftarans.uuid', 'kodepenerbitans.keterangan', 'identitaskendaraans.nouji', 'identitaskendaraans.noregistrasikendaraan')
            ->join('identitaskendaraans', 'pendaftarans.identitaskendaraan_id', '=', 'identitaskendaraans.id')
            ->join('kodepenerbitans', 'pendaftarans.kodepenerbitans_id', '=', 'kodepenerbitans.id')
            // ->where('pendaftarans.posisi', '5')
            ->where('pendaftarans.pos1', '1')
            ->where('pendaftarans.pos2', '1')
            ->where('pendaftarans.pos3', '1')
            ->where('pendaftarans.pos4', '1')
            ->whereNull('pendaftarans.posverif')
            ->where('pendaftarans.tglpendaftaran', request()->t)
            ->orderBy('pendaftarans.noantrian', 'DESC');
        $search = str_replace("/", "", request()->q);

        if ($search != '') {
            $data = $data->where(function ($query) use ($search) {
                $query->where('identitaskendaraans.noregistrasikendaraan', 'LIKE', '%' . $search . '%')
                    ->orWhere('identitaskendaraans.nouji', 'LIKE', '%' . $search . '%');
            });
        }

        return $data->paginate(10);
    }


    public function getMonitoring()
    {

        $data = $this->model1
            ->select('pendaftarans.noantrian','pendaftarans.uuid', 'kodepenerbitans.keterangan', 'identitaskendaraans.nouji', 'pendaftarans.posisi', 'identitaskendaraans.noregistrasikendaraan', 'pendaftarans.pos1', 'pendaftarans.user_pos1', 'pendaftarans.pos2' ,'pendaftarans.user_pos2', 'pendaftarans.pos3' ,'pendaftarans.user_pos3', 'pendaftarans.pos4' ,'pendaftarans.user_pos4', 'pendaftarans.posverif','pendaftarans.user_posverif',
                'u1.name as nama_user_pos1',
                'u2.name as nama_user_pos2',
                'u3.name as nama_user_pos3',
                'u4.name as nama_user_pos4',
                'uv.name as nama_user_posverif'
                )
            ->join('identitaskendaraans', 'pendaftarans.identitaskendaraan_id', '=', 'identitaskendaraans.id')
            ->leftjoin('kodepenerbitans', 'pendaftarans.kodepenerbitans_id', '=', 'kodepenerbitans.id')
            ->leftJoin('users as u1', 'pendaftarans.user_pos1', '=', 'u1.id')
            ->leftJoin('users as u2', 'pendaftarans.user_pos2', '=', 'u2.id')
            ->leftJoin('users as u3', 'pendaftarans.user_pos3', '=', 'u3.id')
            ->leftJoin('users as u4', 'pendaftarans.user_pos4', '=', 'u4.id')
            ->leftJoin('users as uv', 'pendaftarans.user_posverif', '=', 'uv.id')
            ->where('pendaftarans.tglpendaftaran', request()->t)
            ->orderBy('pendaftarans.noantrian', 'DESC');
        $search = str_replace("/", "", request()->q);

        if ($search != '') {
            $data = $data->where(function ($query) use ($search) {
                $query->where('identitaskendaraans.noregistrasikendaraan', 'LIKE', '%' . $search . '%')
                    ->orWhere('identitaskendaraans.nouji', 'LIKE', '%' . $search . '%');
            });
        }

        return $data->paginate(10);
    }

    public function getAllLulus()
    {

        $data = $this->model1
            ->select('pendaftarans.noantrian', 'pendaftarans.uuid', 'kodepenerbitans.keterangan', 'identitaskendaraans.nouji', 'identitaskendaraans.noregistrasikendaraan')
            ->join('identitaskendaraans', 'pendaftarans.identitaskendaraan_id', '=', 'identitaskendaraans.id')
            ->join('kodepenerbitans', 'pendaftarans.kodepenerbitans_id', '=', 'kodepenerbitans.id')
            ->where('pendaftarans.posverif', '1')
            ->where('pendaftarans.tglpendaftaran', request()->t)
            ->orderBy('pendaftarans.noantrian', 'DESC');
        $search = str_replace("/", "", request()->q);

        if ($search != '') {
            $data = $data->where(function ($query) use ($search) {
                $query->where('identitaskendaraans.noregistrasikendaraan', 'LIKE', '%' . $search . '%')
                    ->orWhere('identitaskendaraans.nouji', 'LIKE', '%' . $search . '%');
            });
        }

        return $data->paginate(10);
    }

    public function getAllVerif2()
    {

        $data = $this->model1
            ->select('pendaftarans.noantrian', 'pendaftarans.uuid', 'kodepenerbitans.keterangan', 'identitaskendaraans.nouji', 'identitaskendaraans.noregistrasikendaraan')
            ->join('identitaskendaraans', 'pendaftarans.identitaskendaraan_id', '=', 'identitaskendaraans.id')
            ->join('kodepenerbitans', 'pendaftarans.kodepenerbitans_id', '=', 'kodepenerbitans.id')
            ->where('pendaftarans.posisi', '5')
            ->where('pendaftarans.tglpendaftaran', request()->t)
            ->orderBy('pendaftarans.noantrian', 'DESC');
        $search = str_replace("/", "", request()->q);

        if ($search != '') {
            $data = $data->where(function ($query) use ($search) {
                $query->where('identitaskendaraans.noregistrasikendaraan', 'LIKE', '%' . $search . '%')
                    ->orWhere('identitaskendaraans.nouji', 'LIKE', '%' . $search . '%');
            });
        }

        return $data->paginate(10);
    }

    public function getAllVerif2Lulus()
    {

        $data = $this->model1
            ->select('pendaftarans.noantrian', 'pendaftarans.uuid', 'kodepenerbitans.keterangan', 'identitaskendaraans.nouji', 'identitaskendaraans.noregistrasikendaraan')
            ->join('identitaskendaraans', 'pendaftarans.identitaskendaraan_id', '=', 'identitaskendaraans.id')
            ->join('kodepenerbitans', 'pendaftarans.kodepenerbitans_id', '=', 'kodepenerbitans.id')
            ->where('pendaftarans.posverif2', '1')
            ->where('pendaftarans.tglpendaftaran', request()->t)
            ->orderBy('pendaftarans.noantrian', 'DESC');
        $search = str_replace("/", "", request()->q);

        if ($search != '') {
            $data = $data->where(function ($query) use ($search) {
                $query->where('identitaskendaraans.noregistrasikendaraan', 'LIKE', '%' . $search . '%')
                    ->orWhere('identitaskendaraans.nouji', 'LIKE', '%' . $search . '%');
            });
        }

        return $data->paginate(10);
    }

    public function getAllTLulus()
    {

        $data = $this->model1
            ->select('pendaftarans.noantrian', 'pendaftarans.uuid', 'kodepenerbitans.keterangan', 'identitaskendaraans.nouji', 'identitaskendaraans.noregistrasikendaraan')
            ->join('identitaskendaraans', 'pendaftarans.identitaskendaraan_id', '=', 'identitaskendaraans.id')
            ->join('kodepenerbitans', 'pendaftarans.kodepenerbitans_id', '=', 'kodepenerbitans.id')
            ->where('pendaftarans.posverif', '0')
            ->where('pendaftarans.tglpendaftaran', request()->t)
            ->orderBy('pendaftarans.noantrian', 'DESC');
        $search = str_replace("/", "", request()->q);

        if ($search != '') {
            $data = $data->where(function ($query) use ($search) {
                $query->where('identitaskendaraans.noregistrasikendaraan', 'LIKE', '%' . $search . '%')
                    ->orWhere('identitaskendaraans.nouji', 'LIKE', '%' . $search . '%');
            });
        }

        return $data->paginate(10);
    }

    public function getVerifid($id, $tgl)
    {
        $data = $this->model1;
        $data = $data->where('identitaskendaraan_id', $id);
        $data = $data->where('tglpendaftaran', $tgl);

        return $data->first();
    }

    public function getVerif($id)
    {
        $data = $this->model1
            ->leftjoin('laikjalan', 'pendaftarans.id', '=', 'laikjalan.pendaftaran_id')
            ->where('pendaftarans.uuid', $id);

        return $data->first();
    }

    public function getData($id)
    {
        $data = $this->model1
            ->leftjoin('identitaskendaraans', 'identitaskendaraans.id', '=', 'pendaftarans.identitaskendaraan_id')
            ->leftjoin('datakendaraans', 'identitaskendaraans.id', '=', 'datakendaraans.identitaskendaraan_id')
            ->leftjoin('laikjalan', 'pendaftarans.id', '=', 'laikjalan.pendaftaran_id')
            ->where('pendaftarans.id', $id);

        return $data->first();
    }

    public function getTTD($id)
    {
        $data = UserPKB::where('id', $id);
        return $data->first();
    }

    public function getUserUUID($id)
    {
        $data = UserPKB::select('uuid')->where('id', $id)->first();
        return $data;
    }

    public function getCatatan($id)
    {
        $data = Catatan::where('pendaftaran_id', $id)->where('status', '1')->get();
        return $data;
    }

    public function updateIdentitasKendaraanNouji($id, $data)
    {
        $idIdentitas = $this->model1->where('id',$id)->first()->identitaskendaraan_id;
        $identitas = $this->modelI->where('id', $idIdentitas)->first();
        if ($identitas) {
            $identitas->nouji = $data;
            return $identitas->save();
        }
        return false;
    }


    public function setDatapengujian($id,$jenis_cetak,$status_cetak)
    {
        $checkPengujian = true;
        $tglpendaftaran = date("Y-m-d");
        $data = $this->getData($id);
        if ($data) {
            if ($data->kodepenerbitans_id== '7' || $data->kodepenerbitans_id== '3' || $data->kodepenerbitans_id== '4') {
                $kode = $this->model->select('kodepenerbitans_id','tglpendaftaran')->join('pendaftarans','laikjalan.pendaftaran_id','=','pendaftarans.id')->where('identitaskendaraan_id',$data->identitaskendaraan_id)->where('pendaftarans.kodepenerbitans_id','!=','7')->where('pendaftarans.kodepenerbitans_id','!=','3')->where('pendaftarans.kodepenerbitans_id','!=','4')->where('pendaftarans.kodepenerbitans_id','!=','9')->where('pendaftarans.kodepenerbitans_id','!=','10')->orderBy('pendaftarans.id','DESC')->limit(1)->first();
                if($kode){
                    $tglpendaftaran = $kode->tglpendaftaran;
                }
                if($data->kodepenerbitans_id== '3' || $data->kodepenerbitans_id== '4'){
                    $kode = $data->kodepenerbitans_id;
                }else{
                    $kode = $kode->kodepenerbitans_id;
                }
                $tgluji = date_format(date_create($tglpendaftaran),"dmY");
                if(empty($data->masaberlakuuji)){
                    $data->masaberlakuuji = date('dmY', strtotime($tglpendaftaran. ' + 6 Months'));
                }
            }else{
                $kode= $data->kodepenerbitans_id;
                $tgluji = date("dmY");
                if(empty($data->masaberlakuuji)){
                    $data->masaberlakuuji = date('dmY', strtotime(date("Y-m-d"). ' + 6 Months'));
                }
            }

            $sixMonthsAgo = (new DateTime())->sub(new DateInterval('P6M'));

            $tglPengujian = new DateTime($tglpendaftaran);
            if($tglPengujian < $sixMonthsAgo){
                $checkPengujian = false;
            }

            $masaberlakuuji = $data->masaberlakuuji;

            if ($kode == '1' || $kode == '2' || $kode == '8') {
                $kodewilayahasal = env('APP_KODEWILAYAH');
                $kodewilayah = env('APP_KODEWILAYAH');
            } elseif ($kode == '5') {
                $daerah = Persuratan::select('tujuan','kode')->where('pendaftaran_id', $id)->first();
                if ($daerah) {
                    $kodewilayahasal = Kodewilayah::where('area_code',$daerah->kode)->first();
                    if($kodewilayahasal)
                    {
                        $kodewilayahasal = $kodewilayahasal->area_code;
                    }else{
                        $kodewilayahasal = '';
                    }
                } else {
                    $kodewilayahasal = env('APP_KODEWILAYAH');
                }
                $kodewilayah = env('APP_KODEWILAYAH');
            } elseif ($kode == '6') {
                $daerah = Persuratan::select('tujuan','kode')->where('pendaftaran_id', $id)->first();
                if ($daerah) {
                    $kodewilayahasal = Kodewilayah::where('area_code',$daerah->kode)->first();
                    if($kodewilayahasal)
                    {
                        $kodewilayahasal = $kodewilayahasal->area_code;
                    }else{
                        $kodewilayahasal = '';
                    }
                } else {
                    $kodewilayahasal = env('APP_KODEWILAYAH');
                }
                $kodewilayah = env('APP_KODEWILAYAH');
            } else {
                $kodewilayahasal = $data->kodewilayahasal;
                $kodewilayah = $data->kodewilayah;
            }
            
            $idwilayahasal = Kodewilayah::select('area_id')->where('area_code', $kodewilayahasal)->first();
            if ($idwilayahasal) {
                $idwilayahasal = $idwilayahasal->area_id;
            } else {
                $idwilayahasal = '59';
            }

            $idpetugas = $data->idpenguji;
            // if ($idpetugas < 100) {
            //     $idpetugas = $idpetugas;
            // }
            $idkepaladinas = Kepaladinas::select('idx')->first();
            if (!$idkepaladinas) {
                $idkepaladinas = '199';
            } else {
                $idkepaladinas = $idkepaladinas->idx;
            }
            $iddirektur = Direktur::select('idx')->first();
            if (!$iddirektur) {
                $iddirektur = '19';
            } else {
                $iddirektur = $iddirektur->idx;
            }
            
            if($data->thpembuatan < 2019)
            {
                if (is_null($data->nosertifikatreg) || empty($data->nosertifikatreg) || $data->nosertifikatreg == '-') {
                    $nosrut = '0';
                } else {
                    $nosrut = $data->nosertifikatreg;
                }

                if (is_null($data->tglsertifikatreg) || empty($data->tglsertifikatreg) || $data->tglsertifikatreg == '0000-00-00' || !$this->isValidDate($data->tglsertifikatreg)) {
                    $tglsrut = $data->thpembuatan.'-01-01';
                } else {
                    $tglsrut = $data->tglsertifikatreg;
                }
            }else{
                $nosrut = $data->nosertifikatreg;
                $tglsrut = $data->tglsertifikatreg;
            }

            if(is_null($data->tglsertifikatreg) || empty($data->tglsertifikatreg)){
                $tglsrut = $tgluji;
            }else{
                $tglsertifikatreg = date_create($tglsrut);
                $tglsrut = date_format($tglsertifikatreg, "dmY");
            }

            if($this->isValidDate($tglsrut)){
                $tglsertifikatreg = date_create($tglsrut);
                $tglsrut = date_format($tglsertifikatreg, "dmY");
            }

            $date = DateTime::createFromFormat('Y-m-d', $tglsrut);
            $validYmd = $date && $date->format('Y-m-d') === $tglsrut;

            if ($validYmd) {
                $tglsrut = $date->format('dmY');
            }

            if($data->tgl_registrasikendaraan == '0000-00-00 00:00:00' || strpos($data->tgl_registrasikendaraan, '0000') !== false){
                $data->tgl_registrasikendaraan = null;
            }

            if($data){
                if($data->kelurahan){
                    $alamatFull = $data->alamat.', '.$data->kelurahan.', '.$data->kecamatan.', '.$data->kota;
                }elseif($data->kecamatan){
                    $alamatFull = $data->alamat.', '.$data->kecamatan.', '.$data->kota;
                }else{
                    $alamatFull = $data->alamat;
                }
                
            }else{
                $alamatFull = '';
            }

            if($jenis_cetak == '1'){
                try {
                    $depan    = file_get_contents(public_path() . '/thumbnail_images/' . $data->nouji . '-tampakdepan.jpg');
                    $kanan    = file_get_contents(public_path() . '/thumbnail_images/' . $data->nouji . '-tampakkanan.jpg');
                    $belakang = file_get_contents(public_path() . '/thumbnail_images/' . $data->nouji . '-tampakbelakang.jpg');
                    $kiri     = file_get_contents(public_path() . '/thumbnail_images/' . $data->nouji . '-tampakkiri.jpg');
                } catch (\Exception $e) {
                    $depan = null;
                    $kanan = null;
                    $belakang = null;
                    $kiri = null;
                }
                if($kode == '5')
                {
                    $kode = '7';
                }elseif($kode == '6')
                {
                    $kode = '8';
                }elseif($kode == '9')
                {
                    $kode = '5';
                }elseif($kode == '10')
                {   
                    $kode = '6';
                }elseif($kode == '8')
                {   
                    $kode = '9';
                }
            }else{  
                $checkFoto = Fotomentah::where('nouji',$data->nouji)->first();
                if(empty($checkFoto)){
                    try {
                    $thumbPath1 = public_path() . '/thumbnail_images/' .$data->nouji.'-tampakdepan.jpg';
                    $thumbPath2 = public_path() . '/thumbnail_images/' .$data->nouji.'-tampakkanan.jpg';
                    $thumbPath3 = public_path() . '/thumbnail_images/' .$data->nouji.'-tampakbelakang.jpg';
                    $thumbPath4 = public_path() . '/thumbnail_images/' .$data->nouji.'-tampakkiri.jpg';
                    $data = Fotomentah::create([
                            'nouji'                => $data->nouji,
                            'fotodepanmentah'      => file_get_contents($thumbPath1),
                            'fotobelakangmentah'   => file_get_contents($thumbPath3),
                            'fotokananmentah'      => file_get_contents($thumbPath2),
                            'fotokirimentah'       => file_get_contents($thumbPath4),
                            'statuskompres'        => '0',
                            ]);
                    } catch (\Exception $e) {
                        // dd($e->getMessage());
                    }
                }
                $depan = null;
                $kanan = null;
                $belakang = null;
                $kiri = null;
            }

            if (!empty($data->tgl_registrasikendaraan)) {
                $tglstnk = date_create($data->tgl_registrasikendaraan);
                $batas   = (new DateTime())->modify('-13 days');
                if ($tglstnk < $batas) {
                    if($kode == '1'){
                        $kode = '2';
                    }
                }
            }
            $alatuji_remparkirtotalgayapengereman = (int)$data->alatuji_gayapengeremanparkirkiri+(int)$data->alatuji_gayapengeremanparkirkanan;
            if (!$data->idx) {
                $uji = Datapengujian::Create([
                    'statuspenerbitan'  => $kode,
                    'nouji'             => $data->nouji,
                    'nama'              => $data->nama,
                    'alamat'            => $alamatFull,
                    'noidentitaspemilik' => $data->noidentitaspemilik,
                    'nosertifikatreg'   => $nosrut,
                    'tglsertifikatreg'      => $tglsrut,
                    'nosuratkehilangan'     => $data->nosuratkehilangan,
                    'noregistrasikendaraan' => $data->noregistrasikendaraan,
                    'tgl_registrasikendaraan'=> $data->tgl_registrasikendaraan ?? null,
                    'norangka'              => $data->norangka,
                    'merek'                 => $data->merek,
                    'tipe'                  => $data->tipe,
                    'nomesin'               => $data->nomesin,
                    'jenis'                 => $data->jenis,
                    'subjenis_kendaraan'    => $data->subjenis,
                    'varian_kendaraan'      => $data->varian,
                    'sub_varian_kendaraan'  => $data->tipe,
                    'jbb'                   => $data->jbb ?: 0,
                    'thpembuatan'           => $data->thpembuatan,
                    'bahanbakar'            => $data->bahanbakar,
                    'isisilinder'           => $data->isisilinder ?: 0,
                    'dayamotorpenggerak'    => ceil(floatval(str_replace(",", ".", $data->dayamotorpenggerak))) ?: 1,
                    'idkepaladinas'         => $idkepaladinas,
                    'iddirektur'            => $iddirektur,
                    'kodewilayah'           => $kodewilayah,
                    'kodewilayahasal'       => $kodewilayahasal,
                    'area_from_id'          => $idwilayahasal,
                    'area_from_name'        => $kodewilayahasal,
                    'vehicle_brand_id'      => $data->idmerek,
                    'vehicle_type_id'       => $data->idjenis,
                    'vehicle_sub_id'        => $data->idsubjenis,
                    'vehicle_varian_type_id'=> $data->idtipe,
                    'vehicle_varian_id'     => $data->idvarian,
                    'fuel_id'               => $data->idbahanbakar,
                    'kelasjalan_id'         => $data->idkelasjalanterendah,
                    'jbi'                   => $data->jbi ?: 0,
                    'jbkb'                  => $data->jbkb ?: 0,
                    'jbki'                  => $data->jbki ?: 0,
                    'mst'                   => $data->mst ?: 0,
                    'beratkosong'           => $data->beratkosong ?: 0,
                    'konfigurasisumburoda'  => $data->konfigurasisumburoda,
                    'ukuranban'             => $data->ukuranban,
                    'panjangkendaraan'      => $data->panjangkendaraan ?: 0,
                    'lebarkendaraan'        => $data->lebarkendaraan ?: 0,
                    'tinggikendaraan'       => $data->tinggikendaraan ?: 0,
                    'panjangbakatautangki'  => $data->panjangbakatautangki ?: 0,
                    'lebarbakatautangki'    => $data->lebarbakatautangki ?: 0,
                    'tinggibakatautangki'   => $data->tinggibakatautangki ?: 0,
                    'jumlah_sumbu'          => $data->jumlah_sumbu ?: 0,
                    'julurdepan'            => $data->julurdepan ?: 0,
                    'julurbelakang'         => $data->julurbelakang ?: 0,
                    'jaraksumbu1_2'         => $data->jaraksumbu1_2 ?: 0,
                    'jaraksumbu2_3'         => $data->jaraksumbu2_3 ?: 0,
                    'jaraksumbu3_4'         => $data->jaraksumbu3_4 ?: 0,
                    'jaraksumbu4_5'         => $data->jaraksumbu4_5 ?: 0,
                    'jaraksumbu5_6'         => $data->jaraksumbu5_6 ?: 0,
                    'jaraksumbu6_7'         => $data->jaraksumbu6_7 ?: 0,
                    'jaraksumbu7_8'         => $data->jaraksumbu7_8 ?: 0,
                    'jaraksumbu8_9'         => $data->jaraksumbu8_9 ?: 0,
                    'jaraksumbu9_10'        => $data->jaraksumbu9_10 ?: 0,
                    'jaraksumbu10_11'        => $data->jaraksumbu10_11 ?: 0,
                    'jaraksumbu11_12'        => $data->jaraksumbu11_12 ?: 0,
                    'dayaangkutorang'       => $data->dayaangkutorang ?: 0,
                    'dayaangkutbarang'      => $data->dayaangkutbarang ?: 0,
                    'kelasjalanterendah'    => $data->kelasjalanterendah,
                    'idpetugasuji'          => $idpetugas,
                    'huv_nomordankondisirangka'                 => '1',
                    'huv_nomordantipemotorpenggerak'            => '1',
                    'huv_kondisitangkicorongdanpipabahanbakar'  => '1',
                    'huv_kondisiconverterkit'                   => '1',
                    'huv_kondisidanposisipipapembuangan'        => '1',
                    'huv_ukurandankondisiban'                   => '1',
                    'huv_kondisisistemsuspensi'                 => '1',
                    'huv_kondisisistemremutama'                 => '1',
                    'huv_kondisipenutuplampudanalatpantulcahaya' => '1',
                    'huv_kondisipanelinstrumentdashboard'       => '1',
                    'huv_kondisikacaspion'                      => '1',
                    'huv_kondisispakbor'                        => '1',
                    'huv_bentukbumper'                          => '1',
                    'huv_keberadaandankondisiperlengkapan'      => '1',
                    'huv_rancanganteknis'                       => '1',
                    'huv_keberadaandankondisifasilitastanggapdaruratuntukmobilbus'   => '1',
                    'huv_kondisibadankacaengseltempatdudukmbarangbakmuatantertutup'  => '1',
                    'hum_kondisipenerusdaya'                    => '1',
                    'hum_sudutbebaskemudi'                      => '1',
                    'hum_kondisiremparkir'                      => '1',
                    'hum_fungsilampudanalatpantulcahaya'        => '1',
                    'hum_fungsipenghapuskaca'                   => '1',
                    'hum_tingkatkegelapankaca'                  => '1',
                    'hum_fungsiklakson'                         => '1',
                    'hum_kondisidanfungsisabukkeselamatan'      => '1',
                    'hum_ukurankendaraan'                       => '1',
                    'hum_ukurantempatdudukdanbagiandalamkendaraanuntukmobilbus'       => '1',
                    'berat_sumbu1'                              => $data->berats1,
                    'berat_sumbu2'                              => $data->berats2,
                    'berat_sumbu3'                              => $data->berats3 ?: 0,
                    'berat_sumbu4'                              => $data->berats4 ?: 0,
                    'berat_sumbu5'                              => $data->berats5 ?: 0,
                    'berat_sumbu6'                              => $data->berats6 ?: 0,
                    'berat_sumbu7'                              => $data->berats7 ?: 0,
                    'berat_sumbu8'                              => $data->berats8 ?: 0,
                    'berat_sumbu9'                              => $data->berats9 ?: 0,
                    'berat_sumbu10'                              => $data->berats10 ?: 0,
                    'berat_sumbu11'                              => $data->berats11 ?: 0,
                    'berat_sumbu12'                              => $data->berats12 ?: 0,
                    'alatuji_emisiasapbahanbakarsolar'          => $data->alatuji_emisiasapbahanbakarsolar,
                    'alatuji_emisicobahanbakarbensin'           => $data->alatuji_emisicobahanbakarbensin,
                    'alatuji_emisihcbahanbakarbensin'           => $data->alatuji_emisihcbahanbakarbensin,
                    'alatuji_gayaremparkirtangan'               => $data->alatuji_remparkirtangan ?: 0,
                    'alatuji_gayaremparkirkaki'                 => $data->alatuji_remparkirkaki ?: 0,
                    'alatuji_gayapengereman1kanan'              => $data->gayaremkanan1 ?: 0,
                    'alatuji_gayapengereman2kanan'              => $data->gayaremkanan2 ?: 0,
                    'alatuji_gayapengereman3kanan'              => $data->gayaremkanan3 ?: 0,
                    'alatuji_gayapengereman4kanan'              => $data->gayaremkanan4 ?: 0,
                    'alatuji_gayapengereman5kanan'              => $data->gayaremkanan5 ?: 0,
                    'alatuji_gayapengereman6kanan'              => $data->gayaremkanan6 ?: 0,
                    'alatuji_gayapengereman7kanan'              => $data->gayaremkanan7 ?: 0,
                    'alatuji_gayapengereman8kanan'              => $data->gayaremkanan8 ?: 0,
                    'alatuji_gayapengereman9kanan'              => $data->gayaremkanan9 ?: 0,
                    'alatuji_gayapengereman10kanan'             => $data->gayaremkanan10 ?: 0,
                    'alatuji_gayapengereman11kanan'             => $data->gayaremkanan11 ?: 0,
                    'alatuji_gayapengereman12kanan'             => $data->gayaremkanan12 ?: 0,
                    'alatuji_gayapengereman1kiri'               => $data->gayaremkiri1 ?: 0,
                    'alatuji_gayapengereman2kiri'               => $data->gayaremkiri2 ?: 0,
                    'alatuji_gayapengereman3kiri'               => $data->gayaremkiri3 ?: 0,
                    'alatuji_gayapengereman4kiri'               => $data->gayaremkiri4 ?: 0,
                    'alatuji_gayapengereman5kiri'               => $data->gayaremkiri5 ?: 0,
                    'alatuji_gayapengereman6kiri'               => $data->gayaremkiri6 ?: 0,
                    'alatuji_gayapengereman7kiri'               => $data->gayaremkiri7 ?: 0,
                    'alatuji_gayapengereman8kiri'               => $data->gayaremkiri8 ?: 0,
                    'alatuji_gayapengereman9kiri'               => $data->gayaremkiri9 ?: 0,
                    'alatuji_gayapengereman10kiri'              => $data->gayaremkiri10 ?: 0,
                    'alatuji_gayapengereman11kiri'              => $data->gayaremkiri11 ?: 0,
                    'alatuji_gayapengereman12kiri'              => $data->gayaremkiri12 ?: 0,
                    'alatuji_gayapengeremanparkirkanan'          => $data->alatuji_gayapengeremanparkirkanan ?: 0,
                    'alatuji_gayapengeremanparkirkiri'          => $data->alatuji_gayapengeremanparkirkiri ?: 0,
                    'alatuji_remparkirtotalgayapengereman'      => $alatuji_remparkirtotalgayapengereman ?: 0,
                    'alatuji_remutamatotalgayapengereman'       => $data->alatuji_remutamatotalgayapengereman ?: 0,
                    'alatuji_remutamaselisihgayapengeremanrodakirikanan1'  => $data->alatuji_remutamaselisihgayapengeremanrodakirikanan1 ?: 0,
                    'alatuji_remutamaselisihgayapengeremanrodakirikanan2'  => $data->alatuji_remutamaselisihgayapengeremanrodakirikanan2 ?: 0,
                    'alatuji_remutamaselisihgayapengeremanrodakirikanan3'  => $data->alatuji_remutamaselisihgayapengeremanrodakirikanan3 ?: 0,
                    'alatuji_remutamaselisihgayapengeremanrodakirikanan4'  => $data->alatuji_remutamaselisihgayapengeremanrodakirikanan4 ?: 0,
                    'alatuji_remparkirtangan'                   => $data->alatuji_remparkirtangan ?: 0,
                    'alatuji_remparkirkaki'                     => $data->alatuji_remparkirkaki ?: 0,
                    'alatuji_kincuprodadepan'                   => $data->alatuji_kincuprodadepan ?: 0,
                    'alatuji_tingkatkebisingan'                 => $data->alatuji_tingkatkebisingan ?: 0,
                    'alatuji_lampuutamakekuatanpancarlampukanan' => $data->alatuji_lampuutamakekuatanpancarlampukanan ?: 0,
                    'alatuji_lampuutamakekuatanpancarlampukiri' => $data->alatuji_lampuutamakekuatanpancarlampukiri ?: 0,
                    'alatuji_lampuutamapenyimpanganlampukanan'  => $data->alatuji_lampuutamapenyimpanganlampukanan ?: 0,
                    'alatuji_lampuutamapenyimpanganlampukiri'   => $data->alatuji_lampuutamapenyimpanganlampukiri ?: 0,
                    'alatuji_penunjukkecepatan'                 => $data->alatuji_penunjukkecepatan ?: 0,
                    'alatuji_kedalamanalurban'                  => $data->alatuji_kedalamanalurban ?: 0,
                    'alatuji_alatpemantulcahayatambahan_kuning' => $data->alatuji_alatpemantulcahayatambahan_kuning ?: 0,
                    'alatuji_alatpemantulcahayatambahan_putih'  => $data->alatuji_alatpemantulcahayatambahan_putih ?: 0,
                    'alatuji_alatpemantulcahayatambahan_merah'  => $data->alatuji_alatpemantulcahayatambahan_merah ?: 0,
                    'wheel_base'                                => $data->a ?: 0,
                    'tgluji'                                    => $tgluji,
                    'masaberlakuuji'                            => $masaberlakuuji,
                    'statuslulusuji'                            => '1',
                    'fotodepansmall'                            => $depan,
                    'fotokanansmall'                            => $kanan,
                    'fotobelakangsmall'                         => $belakang,
                    'fotokirismall'                             => $kiri,
                ]);
                if ($uji) {
                    $idx = Pendaftaran::where('id', $id)->first();
                    $idx->idx = $uji->idx;
                    $idx->posisi = '6';
                    $idx->save();
                }
            } else {
                $uji = Datapengujian::where('idx', $data->idx)->first();
                $uji->statuspenerbitan  = $kode;
                $uji->nouji             = $data->nouji;
                $uji->nama              = $data->nama;
                $uji->alamat            = $alamatFull;
                $uji->noidentitaspemilik = $data->noidentitaspemilik;
                $uji->nosertifikatreg   = $nosrut;
                $uji->tglsertifikatreg      = $tglsrut;
                $uji->nosuratkehilangan     = $data->nosuratkehilangan;
                $uji->noregistrasikendaraan = $data->noregistrasikendaraan;
                $uji->tgl_registrasikendaraan = $data->tgl_registrasikendaraan ?? null;
                $uji->norangka              = $data->norangka;
                $uji->merek                 = $data->merek;
                $uji->tipe                  = $data->tipe;
                $uji->nomesin               = $data->nomesin;
                $uji->jbb                   = $data->jbb ?: 0;
                $uji->thpembuatan           = $data->thpembuatan;
                $uji->bahanbakar            = $data->bahanbakar;
                $uji->jenis                 = $data->jenis;
                $uji->subjenis_kendaraan    = $data->subjenis;
                $uji->varian_kendaraan      = $data->varian;
                $uji->sub_varian_kendaraan  = $data->tipe;
                $uji->isisilinder           = $data->isisilinder ?: 0;
                $uji->dayamotorpenggerak    = ceil(floatval(str_replace(",", ".", $data->dayamotorpenggerak))) ?: 1;
                $uji->idkepaladinas         = $idkepaladinas;
                $uji->iddirektur            = $iddirektur;
                $uji->kodewilayah           = $kodewilayah;
                $uji->kodewilayahasal       = $kodewilayahasal;
                $uji->area_from_id          = $idwilayahasal;
                $uji->area_from_name        = $kodewilayahasal;
                $uji->vehicle_brand_id      = $data->idmerek;
                $uji->vehicle_type_id       = $data->idjenis;
                $uji->vehicle_sub_id        = $data->idsubjenis;
                $uji->vehicle_varian_type_id= $data->idtipe;
                $uji->vehicle_varian_id     = $data->idvarian;
                $uji->fuel_id               = $data->idbahanbakar;
                $uji->jbi                   = $data->jbi ?: 0;
                $uji->jbkb                  = $data->jbkb ?: 0;
                $uji->jbki                  = $data->jbki ?: 0;
                $uji->mst                   = $data->mst ?: 0;
                $uji->beratkosong           = $data->beratkosong ?: 0;
                $uji->konfigurasisumburoda  = $data->konfigurasisumburoda;
                $uji->ukuranban             = $data->ukuranban;
                $uji->panjangkendaraan      = $data->panjangkendaraan ?: 0;
                $uji->lebarkendaraan        = $data->lebarkendaraan ?: 0;
                $uji->tinggikendaraan       = $data->tinggikendaraan ?: 0;
                $uji->panjangbakatautangki  = $data->panjangbakatautangki ?: 0;
                $uji->lebarbakatautangki    = $data->lebarbakatautangki ?: 0;
                $uji->tinggibakatautangki   = $data->tinggibakatautangki ?: 0;
                $uji->julurdepan            = $data->julurdepan ?: 0;
                $uji->julurbelakang         = $data->julurbelakang ?: 0;
                $uji->jumlah_sumbu          = $data->jumlah_sumbu ?: 0;
                $uji->jaraksumbu1_2         = $data->jaraksumbu1_2 ?: 0;
                $uji->jaraksumbu2_3         = $data->jaraksumbu2_3 ?: 0;
                $uji->jaraksumbu3_4         = $data->jaraksumbu3_4 ?: 0;
                $uji->jaraksumbu4_5         = $data->jaraksumbu4_5 ?: 0;
                $uji->jaraksumbu5_6         = $data->jaraksumbu5_6 ?: 0;
                $uji->jaraksumbu6_7         = $data->jaraksumbu6_7 ?: 0;
                $uji->jaraksumbu7_8         = $data->jaraksumbu7_8 ?: 0;
                $uji->jaraksumbu8_9         = $data->jaraksumbu8_9 ?: 0;
                $uji->jaraksumbu9_10         = $data->jaraksumbu9_10 ?: 0;
                $uji->jaraksumbu10_11         = $data->jaraksumbu10_11 ?: 0;
                $uji->jaraksumbu11_12         = $data->jaraksumbu11_12 ?: 0;
                $uji->dayaangkutorang       = $data->dayaangkutorang ?: 0;
                $uji->dayaangkutbarang      = $data->dayaangkutbarang ?: 0;
                $uji->kelasjalanterendah    = $data->kelasjalanterendah;
                $uji->kelasjalan_id         = $data->idkelasjalanterendah;
                $uji->idpetugasuji          = $idpetugas;
                $uji->berat_sumbu1          = $data->berats1 ?: 0;
                $uji->berat_sumbu2          = $data->berats2 ?: 0;
                $uji->berat_sumbu3          = $data->berats3 ?: 0;
                $uji->berat_sumbu4          = $data->berats4 ?: 0;
                $uji->berat_sumbu5          = $data->berats5 ?: 0;
                $uji->berat_sumbu6          = $data->berats6 ?: 0;
                $uji->berat_sumbu7          = $data->berats7 ?: 0;
                $uji->berat_sumbu8          = $data->berats8 ?: 0;
                $uji->berat_sumbu9          = $data->berats9 ?: 0;
                $uji->berat_sumbu10          = $data->berats10 ?: 0;
                $uji->berat_sumbu11          = $data->berats11 ?: 0;
                $uji->berat_sumbu12          = $data->berats12 ?: 0;
                $uji->alatuji_emisiasapbahanbakarsolar          = $data->alatuji_emisiasapbahanbakarsolar;
                $uji->alatuji_emisicobahanbakarbensin           = $data->alatuji_emisicobahanbakarbensin;
                $uji->alatuji_emisihcbahanbakarbensin           = $data->alatuji_emisihcbahanbakarbensin;
                $uji->alatuji_gayaremparkirtangan               = $data->alatuji_remparkirtangan ?: 0;
                $uji->alatuji_gayaremparkirkaki                 = $data->alatuji_remparkirkaki ?: 0;
                $uji->alatuji_gayapengereman1kanan              = $data->gayaremkanan1 ?: 0;
                $uji->alatuji_gayapengereman2kanan              = $data->gayaremkanan2 ?: 0;
                $uji->alatuji_gayapengereman3kanan              = $data->gayaremkanan3 ?: 0;
                $uji->alatuji_gayapengereman4kanan              = $data->gayaremkanan4 ?: 0;
                $uji->alatuji_gayapengereman5kanan              = $data->gayaremkanan5 ?: 0;
                $uji->alatuji_gayapengereman6kanan              = $data->gayaremkanan6 ?: 0;
                $uji->alatuji_gayapengereman7kanan              = $data->gayaremkanan7 ?: 0;
                $uji->alatuji_gayapengereman8kanan              = $data->gayaremkanan8 ?: 0;
                $uji->alatuji_gayapengereman9kanan              = $data->gayaremkanan9 ?: 0;
                $uji->alatuji_gayapengereman10kanan              = $data->gayaremkanan10 ?: 0;
                $uji->alatuji_gayapengereman11kanan              = $data->gayaremkanan11 ?: 0;
                $uji->alatuji_gayapengereman12kanan              = $data->gayaremkanan12 ?: 0;
                $uji->alatuji_gayapengereman1kiri              = $data->gayaremkiri1 ?: 0;
                $uji->alatuji_gayapengereman2kiri              = $data->gayaremkiri2 ?: 0;
                $uji->alatuji_gayapengereman3kiri              = $data->gayaremkiri3 ?: 0;
                $uji->alatuji_gayapengereman4kiri              = $data->gayaremkiri4 ?: 0;
                $uji->alatuji_gayapengereman5kiri              = $data->gayaremkiri5 ?: 0;
                $uji->alatuji_gayapengereman6kiri              = $data->gayaremkiri6 ?: 0;
                $uji->alatuji_gayapengereman7kiri              = $data->gayaremkiri7 ?: 0;
                $uji->alatuji_gayapengereman8kiri              = $data->gayaremkiri8 ?: 0;
                $uji->alatuji_gayapengereman9kiri              = $data->gayaremkiri9 ?: 0;
                $uji->alatuji_gayapengereman10kiri              = $data->gayaremkiri10 ?: 0;
                $uji->alatuji_gayapengereman11kiri              = $data->gayaremkiri11 ?: 0;
                $uji->alatuji_gayapengereman12kiri              = $data->gayaremkiri12 ?: 0;
                $uji->alatuji_gayapengeremanparkirkanan         = $data->alatuji_gayapengeremanparkirkanan ?: 0;
                $uji->alatuji_gayapengeremanparkirkiri         = $data->alatuji_gayapengeremanparkirkiri ?: 0;
                $uji->alatuji_remutamatotalgayapengereman       = $data->alatuji_remutamatotalgayapengereman ?: 0;
                $uji->alatuji_remparkirtotalgayapengereman      = $alatuji_remparkirtotalgayapengereman ?: 0;
                $uji->alatuji_remutamaselisihgayapengeremanrodakirikanan1  = $data->alatuji_remutamaselisihgayapengeremanrodakirikanan1 ?: 0;
                $uji->alatuji_remutamaselisihgayapengeremanrodakirikanan2  = $data->alatuji_remutamaselisihgayapengeremanrodakirikanan2 ?: 0;
                $uji->alatuji_remutamaselisihgayapengeremanrodakirikanan3  = $data->alatuji_remutamaselisihgayapengeremanrodakirikanan3 ?: 0;
                $uji->alatuji_remutamaselisihgayapengeremanrodakirikanan4  = $data->alatuji_remutamaselisihgayapengeremanrodakirikanan4 ?: 0;
                $uji->alatuji_remparkirtangan                   = $data->alatuji_remparkirtangan ?: 0;
                $uji->alatuji_remparkirkaki                     = $data->alatuji_remparkirkaki ?: 0;
                $uji->alatuji_kincuprodadepan                   = $data->alatuji_kincuprodadepan ?: 0;
                $uji->alatuji_tingkatkebisingan                 = $data->alatuji_tingkatkebisingan ?: 0;
                $uji->alatuji_lampuutamakekuatanpancarlampukanan = $data->alatuji_lampuutamakekuatanpancarlampukanan ?: 0;
                $uji->alatuji_lampuutamakekuatanpancarlampukiri = $data->alatuji_lampuutamakekuatanpancarlampukiri ?: 0;
                $uji->alatuji_lampuutamapenyimpanganlampukanan  = $data->alatuji_lampuutamapenyimpanganlampukanan ?: 0;
                $uji->alatuji_lampuutamapenyimpanganlampukiri   = $data->alatuji_lampuutamapenyimpanganlampukiri ?: 0;
                $uji->alatuji_penunjukkecepatan                 = $data->alatuji_penunjukkecepatan ?: 0;
                $uji->alatuji_kedalamanalurban                  = $data->alatuji_kedalamanalurban ?: 0;
                $uji->alatuji_alatpemantulcahayatambahan_kuning = $data->alatuji_alatpemantulcahayatambahan_kuning ?: 0;
                $uji->alatuji_alatpemantulcahayatambahan_putih  = $data->alatuji_alatpemantulcahayatambahan_putih ?: 0;
                $uji->alatuji_alatpemantulcahayatambahan_merah  = $data->alatuji_alatpemantulcahayatambahan_merah ?: 0;
                $uji->wheel_base                                = $data->a ?: 0;
                $uji->tgluji                                    = $tgluji;
                $uji->masaberlakuuji                            = $masaberlakuuji;
                $uji->fotodepansmall    = $depan;
                $uji->fotokanansmall    = $kanan;
                $uji->fotokirismall    = $kiri;
                $uji->fotobelakangsmall    = $belakang;
                $uji->save();
            }

            if ($uji) {
                $statuslulusuji = LaikJalan::where('pendaftaran_id', $id)->first();
                $statuslulusuji->statuslulusuji = '1';
                $statuslulusuji->save();

                $updateIden = Identitaskendaraan::where('nouji',$uji->nouji)->first();
                if($updateIden){
                    $masaberlakuuji = substr($uji->masaberlakuuji,4,4).'-'.substr($uji->masaberlakuuji,2,2).'-'.substr($uji->masaberlakuuji,0,2);
                    $now = time();
                    if (strtotime($masaberlakuuji) > $now) {
                        $statuskendaraan = '1';
                    }else{
                        $statuskendaraan = '0';
                    }
                    $tglberlakuuji = $masaberlakuuji;
                    
                    $updateIden->statuskendaraan = $statuskendaraan;
                    $updateIden->tglberlakuuji = $tglberlakuuji;
                    $updateIden->save();
                }
                // $catatan = Catatan::where('pendaftaran_id',$id)->get();
                // if($catatan){
                //     $catatan->status = '0';
                //     $catatan->save();
                // }
                if($status_cetak == '1')
                {
                    try{
                        $this->replicate($id);
                    }catch(\Exception $e){
                    }
                }elseif($status_cetak == '2')
                {
                    try{
                        $this->newData($id);
                    }catch(\Exception $e){
                    }
                }elseif($kode == '3' || $kode == '4')
                {
                    if($checkPengujian == false){
                        try{
                            $this->double($id);
                        }catch(\Exception $e){

                        }
                    }
                }
            }

            return $uji;
        }
    }

    public function unSetDatapengujian($id)
    {
        $idx = Pendaftaran::where('id', $id)->first();
        if ($idx) {
            $del = Datapengujian::where('idx', $idx->idx)->first();
            if ($del) {
                $del->delete();

                $catatan = Catatan::where('pendaftaran_id', $id)->where('status', '0')->get();
                if ($catatan) {
                    $catatan->status = '1';
                    $catatan->Save();
                }
            }

            // if($del){
            $idx = Pendaftaran::where('id', $id)->first();
            $idx->idx   = '';
            $idx->save();

            $statuslulusuji = LaikJalan::where('pendaftaran_id', $id)->first();
            $statuslulusuji->statuslulusuji = '0';
            $statuslulusuji->save();
            // }
            return $idx;
        }
    }

    public function replicate($id)
    {
        $data = $this->model1->select('idx')->where('id',$id)->first();
        if($data)
        {
            $original = Datapengujian::where('idx',$data->idx)->first();

            if ($original) {
                $copy = $original->replicate();
                try {
                    $depan    = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakdepan.jpg');
                    $kanan    = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakkanan.jpg');
                    $belakang = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakbelakang.jpg');
                    $kiri     = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakkiri.jpg');
                } catch (\Exception $e) {
                    $depan = null;
                    $kanan = null;
                    $belakang = null;
                    $kiri = null;
                }
                $copy->statuspenerbitan = '3';
                $copy->fotodepansmall    = $depan;
                $copy->fotokanansmall    = $kanan;
                $copy->fotokirismall    = $kiri;
                $copy->fotobelakangsmall    = $belakang;
                $copy->nokendalikartu= "";
                $copy->status_exam_id= "";
                $copy->rfid= "";
                $copy->perso= "";
                if($copy->save())
                {
                    $original->delete();
                    $dataUp = $this->model1->where('id',$id)->first();
                    $dataUp->idx= $copy->idx;
                    if($dataUp->save())
                    {   
                        $checkPengujian = Datapengujian::where('nouji',$copy->nouji)->where('tgluji', $copy->tgluji)->where('statuspenerbitan','2')->first();
                        if($checkPengujian)
                        {
                            $checkPengujian->delete();
                        }
                        $copy2 = $original->replicate();
                        $copy2->statuspenerbitan = '2';
                        $copy2->fotodepansmall    = $depan;
                        $copy2->fotokanansmall    = $kanan;
                        $copy2->fotokirismall    = $kiri;
                        $copy2->fotobelakangsmall    = $belakang;
                        if($copy2->save())
                        {
                            return true;
                        }
                    }
                }
                return false;
            }
        }
        return false;
    }
    
    public function newData($id)
    {
        $data = $this->model1->select('idx')->where('id',$id)->first();
        if($data)
        {
            $original = Datapengujian::where('idx',$data->idx)->first();

            if ($original) {
                $copy = $original->replicate();
                try {
                    $depan    = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakdepan.jpg');
                    $kanan    = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakkanan.jpg');
                    $belakang = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakbelakang.jpg');
                    $kiri     = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakkiri.jpg');
                } catch (\Exception $e) {
                    $depan = null;
                    $kanan = null;
                    $belakang = null;
                    $kiri = null;
                }
                $copy->fotodepansmall    = $depan;
                $copy->fotokanansmall    = $kanan;
                $copy->fotokirismall    = $kiri;
                $copy->fotobelakangsmall    = $belakang;
                $copy->nokendalikartu= "";
                $copy->status_exam_id= "";
                $copy->rfid= "";
                $copy->perso= "";
                if($copy->save())
                {
                    $original->delete();
                    $dataUp = $this->model1->where('id',$id)->first();
                    $dataUp->idx= $copy->idx;
                    if($dataUp->save())
                    {    
                        return true;
                    }
                }
                return false;
            }
        }
        return false;
    }

    public function double($id)
    {
        $data = $this->model1->select('idx')->where('id',$id)->first();
        if($data)
        {
            $original = Datapengujian::where('idx',$data->idx)->first();

            if ($original) {
                $copy = $original->replicate();
                try {
                    $depan    = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakdepan.jpg');
                    $kanan    = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakkanan.jpg');
                    $belakang = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakbelakang.jpg');
                    $kiri     = file_get_contents(public_path() . '/thumbnail_images/' . $copy->nouji . '-tampakkiri.jpg');
                } catch (\Exception $e) {
                    $depan = null;
                    $kanan = null;
                    $belakang = null;
                    $kiri = null;
                }
                $checkPengujian = Datapengujian::where('nouji',$copy->nouji)->where('tgluji', $copy->tgluji)->where('statuspenerbitan','2')->first();
                if($checkPengujian)
                {
                    $checkPengujian->delete();
                }
                $copy->statuspenerbitan = '2';
                $copy->fotodepansmall    = $depan;
                $copy->fotokanansmall    = $kanan;
                $copy->fotokirismall    = $kiri;
                $copy->fotobelakangsmall    = $belakang;
                $copy->nokendalikartu= "";
                $copy->status_exam_id= "";
                $copy->rfid= "";
                $copy->perso= "";
                if($copy->save())
                {
                    return true;
                }
                return false;
            }
        }
        return false;
    }

    public function createVerif($request)
    {
        return $this->model1->create($request);
    }

    public function checkid($id)
    {
        $data = $this->model1->where('uuid', $id);

        return $data->first();
    }

    public function updateVerif($id, $request)
    {
        $user = auth()->user();
        $update = $this->model->where('pendaftaran_id', $id)->first();
        $update->statuslulusuji = $request->statuslulusuji;
        $update->idpenguji = $request['idpenguji'];
        $update->tglujiulang = $request->tglujiulang;
        $update->catatanverif = $request->catatanverif;

        if ($update->save()) {
            if ($update->statuslulusuji == '1') {
                $this->setDatapengujian($update->pendaftaran_id, $request->jenis_cetak ?? 0, $request->status_cetak ?? 0);
            }

            try {
                if($update->statuslulusuji == '1'){
                    $statusUji = 'lulus';
                }else{
                    $statusUji = 'tidak_lulus';
                }
                // $this->modelP->where('pendaftaran_uuid', $update->uuid)->update(['status' => $statusUji]);
            } catch (\Exception $e) {
                // Handle exception if needed
            }
            
            return $update;
        }
        return false;
    }

    public function approveSurat($id, $request)
    {
        $user = auth()->user();
        $update = $this->model1->where('uuid', $id)->first();
        $update->posisi = '10';
        $update->posverif = $request->posverif;
        $update->user_posverif = $user->id;
        $update->catatanverif = $request->catatanverif;

        if ($update->save()) {
            $updateS = $this->modelS->where('pendaftaran_id', $update->id)->first();
            if ($updateS) {
                $updateS->v_stnk = $request->v_stnk;
                $updateS->v_kartuinduk = $request->v_kartuinduk;
                $updateS->v_srut = $request->v_srut;
                $updateS->v_smartcard = $request->v_smartcard;
                $updateS->v_riwayat = $request->v_riwayat;
                $updateS->catatan = $request->catatan;
                $updateS->status_cetak = $request->posverif;
                $updateS->save();
                return true;
            }
            return true;
        }
        return false;
    }

    public function deleteVerif($id)
    {
        $delete = $this->model->where('uuid', $id);
        $delete->delete();
        return $delete;
    }

    function isValidDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}
