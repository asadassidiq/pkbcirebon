<template>
    <div>
        <div class="card card-custom">
            <div class="card-header">
                <div class="card-title">
                    <span class="card-icon">
                        <i class="flaticon2-lorry text-primary"></i>
                    </span>
                    <h3 class="card-label">Pendaftaran Online</h3>
                </div>
                <div class="card-toolbar">
                    <div class="row">

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-3">
                        <b-form-datepicker id="example-datepicker" v-model="tgl" locale="id"></b-form-datepicker>
                    </div>
                    <div class="col-3">
                        <select class="form-control" v-model="status">
                            <option value="1">Hadir</option>
                            <option value="2">Belum Hadir</option>
                            <option value="3">Semua</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <input class="form-control" type="text" placeholder="serach" v-model="search" />
                    </div>
                    <div class="col-2">
                        <!-- <router-link
                            :to="{ name: 'pendaftaranonline.add' }"
                            class="btn btn-sm btn-icon btn-light-success mr-2"
                            ><i class="flaticon2-add"></i>
                        </router-link> -->

                        <a class="btn btn-sm btn-icon btn-light-info mr-2" @click.prevent="reload" title="reload data"><i
                                class="flaticon2-reload"></i>
                        </a>
                    </div>
                </div>
                <div class="row table-responsive">
                    <div class="col-md-12">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Jenis Pelayanan</th>
                                    <th>No Uji</th>
                                    <th>No Kendaraan</th>
                                    <th>Status</th>
                                    <th>Modify</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="pendaftaran, index in pendaftaranonline.pendaftaranonlines.data" :key="pendaftaran.uuid">
                                    <td>{{ pendaftaran.noantrian }}</td>
                                    <td>{{ pendaftaran.jenis_uji }}</td>
                                    <td>{{ pendaftaran.nouji ?? pendaftaran.nomor_uji }}</td>
                                    <td>{{ pendaftaran.noregistrasikendaraan ?? pendaftaran.nomor_polisi }}</td>
                                    <td>{{ pendaftaran.status }}</td>
                                    <td>
                                        <router-link v-if="pendaftaran.status == 'terdaftar'"
                                            :to="{ name: 'pendaftaranonline.approving', params: { id: pendaftaran.uuid } }">
                                            <i class="far fa-check-square text-success"></i>
                                        </router-link>
                                        <router-link v-if="pendaftaran.status != 'terdaftar'"
                                                :to="{
                                                    name: 'pendaftaran.edit',
                                                    params: { id: pendaftaran.pendaftaran_uuid },
                                                }"
                                            >
                                                <i class="fa fa-edit text-success"></i>
                                        </router-link>
                                        <a
                                            href="javascript:void(0)"
                                            @click="print(pendaftaran.pendaftaran_uuid)"
                                            title="Surat Permohonan"
                                            v-if="pendaftaran.status != 'terdaftar'"
                                        >
                                            <i class="fa fa-print text-info"></i>
                                        </a>
                                        <a
                                            href="javascript:void(0)"
                                            @click="printFormulir(pendaftaran.pendaftaran_uuid)"
                                            title="Formulir Uji"
                                            v-if="pendaftaran.status != 'terdaftar'"
                                        >
                                            <i class="fa fa-print text-warning"></i>
                                        </a>
                                        <a
                                            href="javascript:void(0)"
                                            @click="
                                                deletePendaftaran(pendaftaran.pendaftaran_uuid)
                                            "
                                            data-toggle="tooltip"
                                            title="Hapus Pendaftaran"
                                            v-if="pendaftaran.status != 'terdaftar'"
                                        >
                                            <i class="fas fa-trash text-danger"></i>
                                        </a>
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
                        <b-pagination v-model="page" :total-rows="pendaftaranonline.pendaftaranonlines.total"
                            :per-page="pendaftaranonline.pendaftaranonlines.per_page" aria-controls="pendaftaranonlines" v-if="
                                pendaftaranonline.pendaftaranonlines.data &&
                                pendaftaranonline.pendaftaranonlines.data.length > 0
                            "></b-pagination>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="card card-custom bg-success h-100">
                    <div class="card-body py-4">
                        <div class="text-dark-75 font-weight-bolder font-size-sm mb-2">Jumlah Hadir / Belum Hadir</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-white">Hadir</span>
                            <span class="font-weight-bolder font-size-h4 text-black">{{ statusSummary.hadir }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-white">Belum Hadir</span>
                            <span class="font-weight-bolder font-size-h4 text-black">{{ statusSummary.belumHadir }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card card-custom bg-primary h-100">
                    <div class="card-body py-4">
                        <div class="text-dark-75 font-weight-bolder font-size-sm mb-2">Lulus / Tidak Lulus</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-white">Lulus</span>
                            <span class="font-weight-bolder font-size-h4 text-black">{{ statusSummary.lulus }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-white">Tidak Lulus</span>
                            <span class="font-weight-bolder font-size-h4 text-black">{{ statusSummary.tidakLulus }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card card-custom bg-danger h-100">
                    <div class="card-body py-4">
                        <div class="text-dark-75 font-weight-bolder font-size-sm mb-2">Cancel / Reschedule</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-white">Cancel</span>
                            <span class="font-weight-bolder font-size-h4 text-black">{{ statusSummary.cancel }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-white">Reschedule</span>
                            <span class="font-weight-bolder font-size-h4 text-black">{{ statusSummary.reschedule }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { SET_BREADCRUMB } from "@/core/services/store/breadcrumbs.module";
import { mapState, mapActions } from "vuex";
import Swal from "sweetalert2";
export default {
    data() {
        return {
            search: "",
            status: "3",
            tgl: "",
        };
    },
    created() {
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
        var yyyy = today.getFullYear();
        today = yyyy + '-' + mm + '-' + dd;
        this.tgl = today;
    },
    mounted() {
        this.$store.dispatch(SET_BREADCRUMB, [
            { title: "Pendaftaran" },
            { title: "Online" }
        ]);
    },
    computed: {
        ...mapState(["pendaftaranonline"]),
        statusSummary() {
            const summary = {
                hadir: 0,
                belumHadir: 0,
                lulus: 0,
                tidakLulus: 0,
                cancel: 0,
                reschedule: 0,
            };

            const rows =
                this.pendaftaranonline &&
                this.pendaftaranonline.pendaftaranonlines &&
                this.pendaftaranonline.pendaftaranonlines.data
                    ? this.pendaftaranonline.pendaftaranonlines.data
                    : [];

            rows.forEach((item) => {
                const status = String(item.status || "").toLowerCase();

                if (status.includes("terdaftar")) {
                    summary.belumHadir += 1;
                } else if (status.includes("hadir")) {
                    summary.hadir += 1;
                }

                if (status.includes("tidak lulus")) {
                    summary.tidakLulus += 1;
                } else if (status.includes("lulus")) {
                    summary.lulus += 1;
                }

                if (status.includes("cancel") || status.includes("batal")) {
                    summary.cancel += 1;
                }

                if (status.includes("reschedule") || status.includes("jadwal ulang")) {
                    summary.reschedule += 1;
                }
            });

            return summary;
        },
        page: {
            get() {
                return this.$store.state.pendaftaranonline.page;
            },
            set(val) {
                this.$store.commit("pendaftaranonline/SET_PAGE", val);
            }
        }
    },
    watch: {
        page() {
            this.getPendaftaranOnlines();
        },
        search() {
            this.getPendaftaranOnlines(this.search);
        },
        tgl() {
            this.$store.commit("pendaftaranonline/SET_TGL", this.customFormatter(this.tgl));
            this.getPendaftaranOnlines(this.search);
        },
        status() {
            this.$store.commit("pendaftaranonline/SET_STATUS", this.status);
            this.getPendaftaranOnlines(this.search);
        },
    },
    methods: {
        ...mapActions("pendaftaranonline", ["getPendaftaranOnlines", "removePendaftaranOnline"]),
        deletePendaftaran(id) {
            Swal.fire({
                title: "Hapus Pendaftaran?",
                text: "Anda yakin hapus data ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Iya, hapus ini!",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.removePendaftaranOnline(id).then(() => {
                        Swal.fire(
                            "Deleted!",
                            "Pendaftaran sudah terhapus.",
                            "success",
                        );
                        this.getPendaftaranOnlines();
                    });
                }
            });
        },
        customFormatter(today) {
            return today;
        },
        print(id) {
            window.open("/cetak/" + id + "/permohonan", "_blank");
        },
        printFormulir(id) {
            window.open("/cetak/" + id + "/formulir", "_blank");
        },
        reload() {
            this.getPendaftaranOnlines(this.search);
        },
    },
    components: {

    },
};
</script>