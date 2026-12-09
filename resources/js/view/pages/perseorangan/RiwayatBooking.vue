<template>
    <div class="card card-custom">
        <div class="card-header">
            <div class="card-title">
                <span class="card-icon">
                    <i class="flaticon2-truck text-primary"></i>
                </span>
                <h3 class="card-label">Data Riwayat Booking - {{ perseorangan.name }}</h3>
            </div>

            <div class="card-toolbar">
                <div class="row">
                    <div class="col-sm-6">
                        <input
                            class="form-control"
                            type="text"
                            placeholder="serach"
                            v-model="search"
                        />
                    </div>
                    <div class="col-sm-6">
                        <a
                            class="btn btn-sm btn-icon btn-light-info  mr-1"
                            @click.prevent="reload"
                            title="reload data"
                            ><i class="flaticon2-reload"></i>
                        </a>
                        <router-link
                            class="btn btn-sm btn-icon btn-light-primary"
                            :to="{ name: 'perseorangan.data', params: { id: perseoranganId } }"
                            title="Kembali ke data perseorangan"
                        >
                            <i class="flaticon2-back"></i>
                        </router-link>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Jenis Pendaftaran</th>
                        <th>Plat Nomor</th>
                        <th>Nomor Uji</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(riwayat, index) in riwayatBookings.data">
                        <td>{{ index + 1 }}</td>
                        <td>{{ riwayat.tanggal}}</td>
                        <td>{{ riwayat.jenis_uji }}</td>
                        <td>{{ riwayat.noregistrasikendaraan ?? riwayat.nomor_polisi }}</td>
                        <td>{{ riwayat.nouji ?? riwayat.nomor_uji }}</td>
                        <td>{{ riwayat.status }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            <div class="pull-right">
                <div class="overflow-auto">
                    <b-pagination
                        v-model="page"
                        :total-rows="riwayatBookings.total"
                        :per-page="riwayatBookings.per_page"
                        aria-controls="riwayatBookings"
                        v-if="
                            riwayatBookings.data &&
                            riwayatBookings.data.length > 0
                        "
                    ></b-pagination>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Swal from "sweetalert2";
import { mapState, mapMutations, mapActions } from "vuex";
export default {
    data() {
        return {
            search: '',
            showAddModal: false,
            status: 'add',
        };
    },
    created() {
        const id = this.$route && this.$route.params ? this.$route.params.id : null;
        if (id) {
            this.getRiwayatBookingOnline(id);
            this.editPerseorangan(id);
        }
    },
    computed: {
        ...mapState(["errors"]),
        ...mapState("perseorangan", {
            perseorangan: state => state.perseorangan,
            riwayatBookings: state => state.riwayatBookings,
        }),

        page: {
            get() {
                return this.$store.state.perseorangan.page;
            },
            set(val) {
                this.$store.commit("perseorangan/SET_PAGE", val);
            },
        },
    },
    watch: {
        page() {
            const id = this.$route && this.$route.params ? this.$route.params.id : null;
            this.getRiwayatBookingOnline(id);
        },
        search() {
            const id = this.$route && this.$route.params ? this.$route.params.id : null;
            this.$store.commit("perseorangan/SET_SEARCH", this.search);
            this.getRiwayatBookingOnline(id);
        },
    },
    methods: {
        ...mapMutations("perseorangan", ["CLEAR_KENDARAAN_FORM"]),
        ...mapActions("perseorangan", ["getRiwayatBookingOnline", "editPerseorangan"]),
        reload() {
            const id = this.$route && this.$route.params ? this.$route.params.id : null;
            if (id) {
                this.getRiwayatBookingOnline(id);
            }
        },
    },
};
</script>