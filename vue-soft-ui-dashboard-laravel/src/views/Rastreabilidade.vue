<template>
  <div class="py-4 container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <!-- Cabeçalho do Card -->
          <div class="pb-0 card-header">
            <div class="d-lg-flex">
              <div>
                <h5 class="mb-0">Rastreabilidade de Produtos</h5>
              </div>
              <div class="my-auto mt-4 ms-auto mt-lg-0">
                <div class="my-auto ms-auto">
                  <a class="mb-0 btn bg-gradient-success btn-sm" @click="openAddModal" v-if="create_permission">
                    +&nbsp; Novo Registro
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Corpo do Card -->
          <div class="px-4 pb-4 card-body">
            <vue-good-table
              :columns="columns" 
              :rows="rastreabilidades" 
              v-on:row-click="handleRowClick"
              :search-options="{ enabled: true }"
              :pagination-options="{ enabled: true, perPageDropdown: [10, 25, 50, 100] }"
              :sort-options="{
                enabled: true,
                initialSortBy: {field: 'numero_serie', type: 'desc'}
              }"
              >              
            </vue-good-table>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal para Edição ou Adição -->
    <EditarRastreabilidadeModal
      :id="editingId"
      v-model="isModalVisible"
      @saved="fetchRastreabilidades"
      @deleted="handleDeleted"
    />
  </div>
</template>

<script>
import axios from "axios";
import { VueGoodTable } from "vue-good-table-next";
import "vue-good-table-next/dist/vue-good-table-next.css";
import EditarRastreabilidadeModal from "./components/EditarRastreabilidadeModal.vue";
import { mapActions, mapGetters } from 'vuex';

export default {
  name: "Rastreabilidade",
  components: {
    VueGoodTable,
    EditarRastreabilidadeModal,
  },
  data() {
    return {
      create_permission: false,
      rastreabilidades: [],
      isModalVisible: false,
      editingId: null,
      columns: [        
        { label: "Número de Série", field: "numero_serie", sortable: true, type: 'number' },
        { label: "PA (Ponto de Acabado)", field: "pa", sortable: true },
        { label: "Produto", field: "produto", sortable: true },
        { label: "PV", field: "pv", sortable: true, type: 'number' },        
        { label: "OF", field: "codigo_oferta", sortable: true },
        { label: "Data de Envio", field: "data_enviado", sortable: true },        
        { label: "Status da Garantia", field: "status_garantia", sortable: true },
      ]
    };
  },
  computed: {
    ...mapGetters({
            profile: 'profile/profile'
        }),
  },
  mounted() {
    this.getProfile().then(() => {
      console.log(this.profile);
      this.create_permission = this.profile.permissions.includes('create_rastreabilidade');
      this.create_permission += this.profile.permissions.includes('root');
    });
    this.fetchRastreabilidades();    
  },
  methods: {
    ...mapActions('profile', ['getProfile']),
    handleRowClick(params) {
      this.openEditModal(params.row.id);
    },
    handleDeleted() {
      this.fetchRastreabilidades();
    },
    fetchRastreabilidades() {
      axios
        .get(`${process.env.VUE_APP_API_BASE_URL}/rastreabilidade_friendly`)
        .then((response) => {
          this.rastreabilidades = response.data;
        })
        .catch((error) => {
          console.error("Erro ao buscar rastreabilidades:", error);
        });
    },
    openAddModal() {
      this.editingId = null;
      this.isModalVisible = true;
    },
    openEditModal(id) {
      this.editingId = id;
      this.isModalVisible = true;
    },
    deleteRastreabilidade(id) {
      axios
        .delete(`${process.env.VUE_APP_API_BASE_URL}/rastreabilidades/${id}`)
        .then(() => {
          this.fetchRastreabilidades();
        })
        .catch((error) => {
          console.error("Erro ao excluir registro de rastreabilidade:", error);
        });
    },
  },
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}
</style>
