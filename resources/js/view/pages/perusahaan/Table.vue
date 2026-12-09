<template>
    <div class="card card-custom">
        <div class="card-header">
            <div class="card-title">
                <span class="card-icon">
                    <i class="flaticon2-lorry text-primary"></i>
                </span>
                <h3 class="card-label">Perusahaan</h3>
            </div>
            <div class="card-toolbar">
                <div class="row">
                    <div class="col-7">
                        <input
                            class="form-control"
                            type="text"
                            placeholder="serach"
                            v-model="search"
                        />
                    </div>
                    <div class="col-5">
                        <a
                            class="btn btn-sm btn-icon btn-light-info"
                            @click.prevent="reload"
                            title="reload data"
                            ><i class="flaticon2-reload"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row table-responsive">
                <div class="col-md-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Akun</th>
                                <th>Nama Perusahaan</th>
                                <th>No Telp</th>
                                <th>Email</th>
                                <th>Kendaraan</th>
                                <th>Di Buat</th>
                                <th>Modify</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(perusahaan, index) in perusahaan
                                    .perusahaans.data"
                                :key="perusahaan.id"
                            >
                                <td>{{ index + 1 }}</td>
                                <td>{{ perusahaan.name }}</td>
                                <td>{{ perusahaan.nama_badan_usaha }}</td>
                                <td>{{ perusahaan.telepon }}</td>
                                <td>{{ perusahaan.email }}</td>
                                <td>
                                    {{ perusahaan.total_kendaraan ?? 0 }}
                                    <router-link
                                        class="btn btn-sm btn-primary mr-2"
                                        :to="{
                                            name: 'perusahaan.datakendaraan',
                                            params: { id: perusahaan.uuid },
                                        }"
                                    >
                                        <i class="fa fa-edit mr-1"></i> Kendaraan
                                    </router-link>

                                    <router-link
                                        class="btn btn-sm btn-info"
                                        :to="{
                                            name: 'perusahaan.riwayatbooking',
                                            params: { id: perusahaan.uuid },
                                        }"
                                    >
                                        <i class="fa fa-history mr-1"></i> Riwayat
                                    </router-link>
                                </td>
                                <td>{{ formatCreatedAt(perusahaan.created_at) }}</td>
                                <td>
                                    <router-link
                                        :to="{
                                            name: 'perusahaan.edit',
                                            params: { id: perusahaan.uuid },
                                        }"
                                    >
                                        <i class="fa fa-eye text-success"></i>
                                    </router-link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="pull-right">
                <div class="overflow-auto">
                    <b-pagination
                        v-model="page"
                        :total-rows="perusahaan.perusahaans.total"
                        :per-page="perusahaan.perusahaans.per_page"
                        aria-controls="perusahaans"
                        v-if="
                            perusahaan.perusahaans.data &&
                            perusahaan.perusahaans.data.length > 0
                        "
                    ></b-pagination>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { SET_BREADCRUMB } from "@/core/services/store/breadcrumbs.module";
import Swal from "sweetalert2";
import { mapState,mapGetters,mapActions } from "vuex";
export default {
    created() {
        this.getPerusahaans(this.search);
    },
    data() {
        return {
            search: "",
        };
    },
    mounted() {
        this.$store.dispatch(SET_BREADCRUMB, [
            { title: "Perusahaan" },
            { title: "Data" },
        ]);
    },
    computed: {
        ...mapGetters(["currentNotifInfo"]),
        ...mapState(["perusahaan"]),
        page: {
            get() {
                return this.$store.state.perusahaan.page;
            },
            set(val) {
                this.$store.commit("perusahaan/SET_PAGE", val);
            },
        },
    },
    watch: {
        page() {
            this.getPerusahaans(this.search);
        },
        search() {
            this.getPerusahaans(this.search);
        },
    },
    methods: {
        ...mapActions("perusahaan", [
            "getPerusahaans",
            "removePerusahaan",
            "editPerusahaan",
        ]),
        deletePerusahaan(id) {
            Swal.fire({
                title: "Hapus Perusahaan?",
                text: "Anda yakin hapus data ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Iya, hapus ini!",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.removePerusahaan(id).then(() => {
                        Swal.fire(
                            "Deleted!",
                            "Perusahaan sudah terhapus.",
                            "success",
                        );
                        this.getPerusahaans();
                    });
                }
            });
        },
        caridata() {
            this.editPerusahaan(this.perusahaan.perusahaan.id).then(() => {
                this.$router.push({
                    name: "perusahaan.edit",
                    params: { id: this.perusahaan.perusahaan.id },
                });
            });
        },
        print(id) {
            window.open("/cetak/" + id + "/permohonan", "_blank");
        },
        reload() {
            this.getPerusahaans(this.search);
        },
        formatCreatedAt(value) {
            if (!value) {
                return "-";
            }

            const date = new Date(value);
            if (Number.isNaN(date.getTime())) {
                return value;
            }

            const datePart = new Intl.DateTimeFormat("id-ID", {
                day: "2-digit",
                month: "2-digit",
                year: "numeric",
                timeZone: "Asia/Jakarta",
            }).format(date);

            const timePart = new Intl.DateTimeFormat("id-ID", {
                hour: "2-digit",
                minute: "2-digit",
                hour12: false,
                timeZone: "Asia/Jakarta",
            }).format(date);

            return `${datePart} ${timePart}`;
        },
    },
    components: {
        
    },
};
</script>
