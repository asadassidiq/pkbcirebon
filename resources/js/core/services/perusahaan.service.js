import ApiService from "./api.service.js";
export default {
    getPerusahaanPage(page = 1) {
        return ApiService.get("/perusahaan?page=" + page);
    },
    getPerusahaans(page,tipe,search) {
        return ApiService.get(`/perusahaan?page=${page}&t=${tipe}&q=${search}`);
    },
    getPerusahaan(id) {
        return ApiService.get(`/perusahaan/user/${id}`);
    },
    updatePerusahaan(id, data) {
        return ApiService.put(`/perusahaan/${id}`, data);
    },
    getDatakendaraanOnline(id, page = 1, search = "") {
        return ApiService.get(`/perusahaan/${id}?page=${page}&s=${search}`);
    },
    storeDatakendaraanOnline(data) {
        return ApiService.post(`/perusahaan`, data);
    },
    updateDatakendaraanOnline(id, data) {
        return ApiService.put(`/perusahaan/${id}`, data);
    },
    deleteDatakendaraanOnline(id) {
        return ApiService.delete(`/perusahaan/${id}`);
    },
    getRiwayatBookingOnline(id, page = 1, search = "") {
        return ApiService.get(`/riwayat-booking/${id}?page=${page}&s=${search}`);
    }
    
};
