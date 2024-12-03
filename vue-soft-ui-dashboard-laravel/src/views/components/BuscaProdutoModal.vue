<template>
  <el-dialog v-model="isVisible" title="Buscar Produto" width="600px">
    <el-form label-width="200px">
      <el-form-item label="Filtros">
        <el-input
          v-model="searchTerm.produto"
          placeholder="Nome do Produto"
          style="margin-bottom: 10px;"
        ></el-input>
        <el-input
          v-model="searchTerm.ncm"
          placeholder="Código NCM"
          style="margin-bottom: 10px;"
        ></el-input>
        <el-input
          v-model="searchTerm.net"
          placeholder="Net"
          style="margin-bottom: 10px;"
        ></el-input>
        <el-button type="primary" @click="buscarProduto">Buscar</el-button>
      </el-form-item>
      <el-table :data="produtos" style="width: 100%">
        <el-table-column prop="id" label="ID" width="50" v-if="false"></el-table-column>
        <el-table-column prop="produto" label="Nome"></el-table-column>
        <el-table-column prop="net" label="Número NET"></el-table-column>
        <el-table-column prop="ncm" label="Código NCM"></el-table-column>
        <el-table-column label="Ações" width="120">
          <template #default="scope">
            <el-button
              type="primary"
              size="mini"
              @click="selecionarProduto(scope.row)"
            >
              Selecionar
            </el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-form>
    <template #footer>
      <el-button @click="closeModal">Fechar</el-button>
    </template>
  </el-dialog>
</template>

<script>
import axios from "axios";

export default {
  name: "BuscaProdutoModal",
  props: {
    modelValue: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      searchTerm: {
        produto: "",
        ncm: "",
        net: "",
      },
      produtos: [],
    };
  },
  computed: {
    isVisible: {
      get() {
        return this.modelValue;
      },
      set(value) {
        this.$emit("update:modelValue", value);
      },
    },
  },
  methods: {
    async buscarProduto() {
      try {
        const response = await axios.get(
          `${process.env.VUE_APP_API_BASE_URL}/busca/produto`,
          {
            params: {
              produto: this.searchTerm.produto,
              ncm: this.searchTerm.ncm,
              net: this.searchTerm.net,
            },
          }
        );
        this.produtos = response.data;
        console.log("Produtos encontrados:", this.produtos);
      } catch (error) {
        console.error("Erro ao buscar produtos:", error);
      }
    },
    selecionarProduto(produto) {
      this.$emit("produto-selecionado", produto);
      this.closeModal();
    },
    closeModal() {
      this.isVisible = false;
      this.searchTerm = { produto: "", ncm: "", net: "" };
      this.produtos = [];
    },
  },
};
</script>

<style scoped>
/* Estilos adicionais */
</style>
