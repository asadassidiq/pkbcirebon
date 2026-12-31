<?php

namespace App\Repositories;

use App\Models\UserOnline;
use App\Models\DatakendaraanOnline;
use Illuminate\Support\Facades\DB;
class UserOnlineRepository
{
    protected $model, $model1;

    public function __construct(UserOnline $model, DatakendaraanOnline $model1)
    {
        $this->model = $model;
        $this->model1 = $model1;
    }

    public function getAll()
    {
        $tipe = request()->t;
        if($tipe == 1){
            $tipe = 'perseorangan';
        } elseif($tipe == 2){
            $tipe = 'perusahaan';
        }
        $data = $this->model->select('uuid','no_identitas', 'name', 'nama_badan_usaha', 'email', 'telepon','provinsi', 'kabupaten', 'kecamatan', 'kelurahan', 'alamat','users_pkb.created_at', DB::raw('COUNT(datakendaraan_online.id) as total_kendaraan') );
        $data = $data->leftjoin('datakendaraan_online', 'users_pkb.uuid', '=', 'datakendaraan_online.user_id');
        $data = $data->where('users_pkb.tipe_akun', $tipe);
        $search = str_replace("/", "", request()->q);

        if ($search != '') {
            $data = $data->where('users_pkb.nama_badan_usaha', 'LIKE', '%' . $search . '%');
            $data = $data->orWhere('users_pkb.name', 'LIKE', '%' . $search . '%');
        }

        return $data->groupBy('users_pkb.id')->orderBy('users_pkb.created_at','desc')->paginate(10);
    }

    public function getUserOnline(string $id)
    {
        return $this->model->where('uuid', $id)->first();
    }

    public function getDatakendaraanOnline(string $id)
    {
        $search = str_replace("/", "", request()->s);
        $user = $this->model->where('uuid', $id)->first();
        if($user->tipe_akun == 'perseorangan') {
            $data = $this->model->select('users_pkb.uuid','bookings.nomor_uji as nouji', 'bookings.nomor_polisi as noregistrasikendaraan','identitaskendaraans.tglberlakuuji')->leftJoin('bookings', 'bookings.user_id', '=', 'users_pkb.id')->leftjoin('identitaskendaraans', 'identitaskendaraans.nouji', '=', 'bookings.nomor_uji')->where('users_pkb.id', $user->id);
            if ($search != '') {
                $data = $data->where('bookings.nomor_polisi', 'LIKE', '%' . $search . '%')
                            ->orWhere('bookings.nomor_uji', 'LIKE', '%' . $search . '%');
            }
        } elseif($user->tipe_akun == 'perusahaan') {
            $data = $this->model1->select('datakendaraan_online.id','datakendaraan_online.user_id','datakendaraan_online.noregistrasikendaraan', 'datakendaraan_online.nouji','datakendaraan_online.status','identitaskendaraans.tglberlakuuji')->leftjoin('identitaskendaraans', 'identitaskendaraans.nouji', '=', 'datakendaraan_online.nouji')->where('user_id', $user->uuid);

            if ($search != '') {
                $data = $data->where('datakendaraan_online.noregistrasikendaraan', 'LIKE', '%' . $search . '%')
                            ->orWhere('datakendaraan_online.nouji', 'LIKE', '%' . $search . '%');
            }
        }
        return $data->paginate(10);
    }

    public function storeDatakendaraanOnline(array $data)
    {
        $data['user_id'] = $data['uuid'] ?? null;
        unset($data['uuid']);
        if ($data['nouji'] != '-' && $data['nouji'] != '') {
            $checkDoubleNouji = $this->model1->where('user_id', $data['user_id'])->where('nouji', $data['nouji'])->first();
            if ($checkDoubleNouji) {
                return 'Data dengan nomor uji tersebut sudah ada.';
            }
        }
        $checkDoubleNoregistrasikendaraan = $this->model1->where('user_id', $data['user_id'])->where('noregistrasikendaraan', $data['noregistrasikendaraan'])->first();
        if ($checkDoubleNoregistrasikendaraan && $data['noregistrasikendaraan'] != '-') {
            return 'Data dengan nomor registrasi kendaraan tersebut sudah ada.';
        }
        return $this->model1->create($data);
    }

    public function deleteDatakendaraanOnline(string $id)
    {
        $existingData = $this->model1->where('id', $id)->first();
        if ($existingData) {
            $existingData->delete();
        }
        return null;
    }

    public function updateDatakendaraanOnline(string $id, array $data)
    {
        $existingData = $this->model1->where('id', $id)->first();
        if ($existingData) {
            if ($data['nouji'] != '-' && $data['nouji'] != '') {
                $checkDoubleNouji = $this->model1->where('user_id', $existingData->user_id)->where('nouji', $data['nouji'])->first();
                if ($checkDoubleNouji && $data['nouji'] != $existingData->nouji) {
                    return 'Data dengan nomor uji tersebut sudah ada.';
                }
            }
            $checkDoubleNoregistrasikendaraan = $this->model1->where('user_id', $existingData->user_id)->where('noregistrasikendaraan', $data['noregistrasikendaraan'])->first();
            if ($checkDoubleNoregistrasikendaraan && $data['noregistrasikendaraan'] != $existingData->noregistrasikendaraan) {
                return 'Data dengan nomor registrasi kendaraan tersebut sudah ada.';
            }

            return $existingData->update($data);
        }
        return null;
    }

    public function getRiwayatBookingOnline($id)
    {
        $search = str_replace("/", "", request()->q);
        $data = $this->model->select('users_pkb.uuid','bookings.kode_booking','bookings.nomor_uji','identitaskendaraans.nouji', 'bookings.nomor_polisi','identitaskendaraans.noregistrasikendaraan','bookings.tanggal','bookings.jenis_uji', 'bookings.status')
            ->leftJoin('bookings', 'bookings.user_id', '=', 'users_pkb.id')
            ->leftJoin('pendaftarans', 'pendaftarans.uuid', '=', 'bookings.pendaftaran_uuid')
            ->leftjoin('identitaskendaraans', 'identitaskendaraans.nouji', '=', 'bookings.nomor_uji')
            ->where('users_pkb.uuid', $id)
            ->where(function($query) use ($search) {
            $query->where('bookings.kode_booking', 'like', "%{$search}%")
                    ->orWhere('bookings.nomor_uji', 'like', "%{$search}%")
                    ->orWhere('identitaskendaraans.nouji', 'like', "%{$search}%")
                    ->orWhere('bookings.nomor_polisi', 'like', "%{$search}%")
                    ->orWhere('identitaskendaraans.noregistrasikendaraan', 'like', "%{$search}%");
            });
        return $data->paginate(10);
    }

}