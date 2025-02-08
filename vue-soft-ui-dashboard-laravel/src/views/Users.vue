<template>
  <div>
    <BaseHeader title="Usuários" />
    <Card>
      <CardContent>
        <div class="px-4 pb-4 card-body">
          <vue-good-table :columns="columns" :rows="users" v-on:row-click="handleRowClick"
            :search-options="{ enabled: true }"
            :pagination-options="{ enabled: true, perPageDropdown: [10, 25, 50, 100] }" :sort-options="{
              enabled: true,
              initialSortBy: { field: 'attributes.name', type: 'desc' }
            }">
          </vue-good-table>
        </div>
      </CardContent>
    </Card>

    <!-- Modal para Edição de Usuário -->
    <el-dialog v-model="isModalVisible" title="Editar Usuário" width="600px">
      <el-form label-width="120px">
        <el-form-item label="Nome">
          <el-input v-model="selectedUser.attributes.name"></el-input>
        </el-form-item>
        <el-form-item label="Email">
          <el-input v-model="selectedUser.attributes.email"></el-input>
        </el-form-item>
        <soft-button-dark width="140px" @click.prevent="saveChanges"><span>Salvar</span></soft-button-dark>
        <soft-button-dark width="140px" @click.prevent="closeModal"><span>Cancelar</span></soft-button-dark>

        <el-divider></el-divider>

        <el-label>Gerenciamento de Senha</el-label>
        <el-form-item label="Nova Senha">
        <el-input v-model="selectedUser.attributes.new_password" type="password"
            placeholder="Digite a nova senha"></el-input>
        </el-form-item>
        <soft-button-dark @click.prevent="changePassword" v-if="this.selectedUser.attributes.new_password"><span>Alterar
            Senha</span> </soft-button-dark>
      </el-form>
      <template #footer>

      </template>
    </el-dialog>
  </div>
</template>

<script>
import secure_api from "../services/secure-api";
import { VueGoodTable } from "vue-good-table-next";
import "vue-good-table-next/dist/vue-good-table-next.css";
import SoftButtonDark from "@/components/SoftButtonDark.vue";
import showSwal from "/src/mixins/showSwal.js";

export default {
  name: "Rastreabilidade",
  components: {
    VueGoodTable,
    SoftButtonDark
  },
  data() {
    return {
      users: [],
      isModalVisible: false, // Controle de visibilidade do modal
      selectedUser: null,
      columns: [
        { label: "Nome", field: "attributes.name", sortable: true },
        { label: "E-mail", field: "attributes.email", sortable: true },
      ],
    };
  },
  computed: {

  },
  mounted() {
    this.fetchUsers();
  },
  methods: {
    handleRowClick(params) {
      console.log("linha clicada", params);
      this.openEditModal(params.row);
    },
    handleDeleted() {
      console.log("usuário deletado");
    },
    fetchUsers() {
      secure_api
        .get(`${process.env.VUE_APP_API_BASE_URL}/users`)

        .then((response) => {
          const user_data = response.data.data;
          if (user_data && user_data.length > 0) {
            this.users = user_data;
          } else {
            console.error("Nenhum registro de rastreabilidade encontrado.");
          }
        })
        .catch((error) => {
          console.error("Erro ao buscar usuários:", error);
        });
    },
    openAddModal() {
      this.isModalVisible = true;
    },
    openEditModal(user) {
      console.log("Abrindo modal de edição para o usuário com id", user);
      this.selectedUser = user;
      this.isModalVisible = true;
    },
    closeModal() {
      this.isModalVisible = false;
    },
    async saveChanges() {
      console.log("Salvando alterações para o usuário", this.selectedUser);
      try {
        let response = await secure_api
          .put(`${process.env.VUE_APP_API_BASE_URL}/user_manager/${this.selectedUser.id}`, {
            name: this.selectedUser.attributes.name,
            email: this.selectedUser.attributes.email,
          });
        console.log("Usuário atualizado com sucesso", response);
        showSwal.methods.showSwal({
          type: "success",
          message: "Usuário atualizado com sucesso!",
          width: 500,
        });
      }
      catch (error) {
        console.error("Erro ao atualizar usuário:", error);
        showSwal.methods.showSwal({
          type: "error",
          message: "Erro ao atualizar usuário!",
          width: 500,
        });
      };
      this.closeModal();
    },
    changePassword() {
      secure_api
        .put(`${process.env.VUE_APP_API_BASE_URL}/users/${this.selectedUser.id}/password`, {
          password: this.selectedUser.attributes.new_password,
        })
        .then((response) => {
          console.log("Senha alterada com sucesso", response);
          showSwal.methods.showSwal({
            type: "success",
            message: "Senha alterada com sucesso!",
            width: 500,
          });
          this.closeModal();
        })
        .catch((error) => {
          console.error("Erro ao alterar senha:", error);
          showSwal.methods.showSwal({
            type: "error",
            message: "Erro ao alterar senha!",
            width: 500,
          });
        });
    },
  },
};
</script>
