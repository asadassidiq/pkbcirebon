<template>
    <div class="card card-custom">
        <div class="card-header">
            <div class="card-title">
                <span class="card-icon">
                    <i class="flaticon2-truck text-primary"></i>
                </span>
                <h3 class="card-label">Data Kendaraan - {{ perseorangan.name }}</h3>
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
                    <tr v-for="(kendaraan, index) in kendaraans.data">
                        <td>{{ index + 1 }}</td>
                        <td>{{ kendaraan.tanggal}}</td>
                        <td>{{ kendaraan.jenis_uji }}</td>
                        <td>{{ kendaraan.noregistrasikendaraan ?? kendaraan.nomor_polisi }}</td>
                        <td>{{ kendaraan.nouji ?? kendaraan.nomor_uji }}</td>
                        <td>{{ kendaraan.status }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            <div class="pull-right">
                <div class="overflow-auto">
                    <b-pagination
                        v-model="page"
                        :total-rows="kendaraans.total"
                        :per-page="kendaraans.per_page"
                        aria-controls="kendaraans"
                        v-if="
                            kendaraans.data &&
                            kendaraans.data.length > 0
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
            kendaraans: state => state.kendaraans,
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