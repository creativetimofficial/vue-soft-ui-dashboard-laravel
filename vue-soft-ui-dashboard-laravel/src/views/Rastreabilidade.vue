<template>
  <div class="py-4 container-fluid">
    <div class="row">
      <div class="col-12">
        <!-- Card de Busca -->
        <div class="card mb-4">
          <div class="card-body">
            <h5 class="card-title">Busca de Rastreabilidade</h5>
            <form @submit.prevent="buscarDados">
              <div class="row">
                <!-- Número de Série -->
                <div class="col-md-4 mb-3">
                  <label for="numeroSerie" class="form-label">Número de Série</label>
                  <input type="text" id="numeroSerie" v-model="filtros.numeroSerie" class="form-control"
                    placeholder="Digite o número de série" />
                </div>

                <!-- PA -->
                <div class="col-md-4 mb-3">
                  <label for="pa" class="form-label">PA</label>
                  <input type="text" id="pa" v-model="filtros.pa" class="form-control" placeholder="Digite o PA" />
                </div>

                <!-- Produto 
                <div class="col-md-4 mb-3">
                  <label for="produto" class="form-label">Produto</label>
                  <input type="text" id="produto" v-model="filtros.produto" class="form-control"
                    placeholder="Digite o produto" />
                </div> -->
              </div>

              <div class="row">
                <!-- PV -->
                <div class="col-md-4 mb-3">
                  <label for="pv" class="form-label">PV</label>
                  <input type="text" id="pv" v-model="filtros.pv" class="form-control" placeholder="Digite o PV" />
                </div>

                <!-- OF -->
                <div class="col-md-4 mb-3">
                  <label for="of" class="form-label">OF</label>
                  <input type="text" id="of" v-model="filtros.of" class="form-control" placeholder="Digite o OF" />
                </div>
              </div>

              <!-- Busca por Range de Número de Série (Collapse) -->
              <div class="row">
                <div class="col-md-12 mb-3">
                  <div class="d-flex align-items-center mb-2">
                    <button 
                      class="btn btn-link p-0 text-decoration-none d-flex align-items-center"
                      type="button"
                      @click="buscaRangeAberta = !buscaRangeAberta"
                    >
                      <i :class="buscaRangeAberta ? 'fas fa-chevron-down' : 'fas fa-chevron-right'" class="me-2"></i>
                      <span class="form-label mb-0">Busca Avançada por Range de Número de Série</span>
                    </button>
                  </div>
                  
                  <transition name="collapse">
                    <div v-show="buscaRangeAberta">
                      <div class="row">
                        <div class="col-md-4 mb-3">
                          <label for="numeroSerieInicial" class="form-label">Número de Série Inicial</label>
                          <input 
                            type="number" 
                            id="numeroSerieInicial" 
                            v-model="filtros.range.numeroSerieInicial" 
                            class="form-control"
                            placeholder="Ex: 45000"
                            @input="limparNumeroSerie"
                          />
                        </div>
                        <div class="col-md-4 mb-3">
                          <label for="quantidade" class="form-label">Quantidade</label>
                          <input 
                            type="number" 
                            id="quantidade" 
                            v-model="filtros.range.quantidade" 
                            class="form-control"
                            placeholder="Ex: 10"
                            @input="limparNumeroSerieFinal"
                          />
                        </div>
                        <div class="col-md-4 mb-3">
                          <label for="numeroSerieFinal" class="form-label">Número de Série Final</label>
                          <input 
                            type="number" 
                            id="numeroSerieFinal" 
                            v-model="filtros.range.numeroSerieFinal" 
                            class="form-control"
                            placeholder="Ex: 45100"
                            @input="limparQuantidade"
                          />
                        </div>
                      </div>
                      <small class="text-muted">
                        Preencha o Número de Série Inicial e escolha entre Quantidade (n registros) ou Número de Série Final (range). 
                        Esta busca ignora o campo "Número de Série" acima.
                      </small>
                    </div>
                  </transition>
                </div>
              </div>

              <!-- Filtros de Tipo de Arquivo (Collapse) -->
              <div class="row">
                <div class="col-md-12 mb-3">
                  <div class="d-flex align-items-center mb-2">
                    <button 
                      class="btn btn-link p-0 text-decoration-none d-flex align-items-center"
                      type="button"
                      @click="filtrosArquivoAbertos = !filtrosArquivoAbertos"
                    >
                      <i :class="filtrosArquivoAbertos ? 'fas fa-chevron-down' : 'fas fa-chevron-right'" class="me-2"></i>
                      <span class="form-label mb-0">Filtrar por Tipos de Arquivo</span>
                    </button>
                  </div>
                  
                  <transition name="collapse">
                    <div v-show="filtrosArquivoAbertos">
                      <div class="d-flex gap-3 mb-2">
                        <div class="form-check">
                          <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="filtroProjeto" 
                            v-model="filtros.tiposArquivo.projeto"
                          />
                          <label class="form-check-label" for="filtroProjeto">
                            Projeto
                          </label>
                        </div>
                        <div class="form-check">
                          <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="filtroTeste" 
                            v-model="filtros.tiposArquivo.teste"
                          />
                          <label class="form-check-label" for="filtroTeste">
                            Teste
                          </label>
                        </div>
                        <div class="form-check">
                          <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="filtroManutencao" 
                            v-model="filtros.tiposArquivo.manutencao"
                          />
                          <label class="form-check-label" for="filtroManutencao">
                            Manutenção
                          </label>
                        </div>
                        <div class="form-check">
                          <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="filtroDocumentos" 
                            v-model="filtros.tiposArquivo.documentos"
                          />
                          <label class="form-check-label" for="filtroDocumentos">
                            Documentos
                          </label>
                        </div>
                      </div>
                      <small class="text-muted">Marque para buscar apenas rastreabilidades que possuem ao menos um arquivo do tipo selecionado</small>
                    </div>
                  </transition>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12 text-end">
                  <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <div class="card">
          <!-- Cabeçalho do Card -->
          <div class="pb-0 card-header">
            <div class="d-lg-flex">
              <div>
                <h5 class="mb-0">{{ table_title }}</h5>
              </div>
              <div class="my-auto mt-4 ms-auto mt-lg-0">
                <div class="my-auto ms-auto d-flex gap-2">
                  <soft-button-primary  
                    @click="exportarParaExcel"
                    v-if="rastreabilidades.length > 0"
                    title="Exportar resultados para Excel"
                  >
                    <i class="fas fa-file-excel me-1"></i>
                    Exportar XLSX
                  </soft-button-primary>
                  <soft-button-primary @click="openAddModal" v-if="create_permission">Novo Registro</soft-button-primary>
                </div>
              </div>
            </div>
          </div>

          <!-- Corpo do Card -->
          <div class="px-4 pb-4 card-body">
            <vue-good-table :columns="columns" :rows="rastreabilidades" v-on:row-click="handleRowClick"
              :search-options="{ enabled: true }"
              :pagination-options="{ enabled: true, perPageDropdown: [10, 25, 50, 100] }" :sort-options="{
                enabled: true,
                initialSortBy: { field: 'id', type: 'desc' }
              }">
            </vue-good-table>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal para Edição ou Adição -->
    <EditarRastreabilidadeModal :id="editingId" v-model="isModalVisible" @saved="fetchRastreabilidades"
      @deleted="handleDeleted" />
  </div>
</template>

<script>
import axios from "axios";
import { VueGoodTable } from "vue-good-table-next";
import "vue-good-table-next/dist/vue-good-table-next.css";
import EditarRastreabilidadeModal from "./components/EditarRastreabilidadeModal.vue";
import { mapActions, mapGetters } from 'vuex';
import SoftButtonPrimary from "@/components/SoftButtonPrimary.vue";
import * as XLSX from 'xlsx';

export default {
  name: "Rastreabilidade",
  components: {
    VueGoodTable,
    EditarRastreabilidadeModal,
    SoftButtonPrimary,
  },
  data() {
    return {
      create_permission: false,
      rastreabilidades: [],
      isModalVisible: false,
      editingId: null,
      filtrosArquivoAbertos: false,
      buscaRangeAberta: false,
      columns: [
        { label: "Número de Série", field: "id", sortable: true, type: 'number' },
        { label: "PA (Ponto de Acabado)", field: "pa", sortable: true },
        { label: "Produto", field: "produto", sortable: true },
        { label: "PV", field: "pv", sortable: true, type: 'number' },
        { label: "OF", field: "codigo_oferta", sortable: true },
        { 
          label: "Data de Envio", 
          field: "data_enviado", 
          sortable: true, 
          formatFn: (value) => value ? value : "NÃO INFORMADO"
        },
        { label: "Status da Garantia", field: "status_garantia", sortable: true },
      ],
      filtros: {
        numeroSerie: null,
        pa: null,
        produto: null,
        pv: null,
        of: null,
        range: {
          numeroSerieInicial: null,
          quantidade: null,
          numeroSerieFinal: null,
        },
        tiposArquivo: {
          projeto: false,
          teste: false,
          manutencao: false,
          documentos: false,
        },
      },
      table_title: "Últimos registros de rastreabilidade",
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
        .get(`${process.env.VUE_APP_API_BASE_URL}/rastreabilidade_friendly`, {
          params: {
            limit: 10,
            orderBy: 'id', // Usado diretamente sem definição de variável
            order: 'desc'
          }
        })

        .then((response) => {
          if (response.data && response.data.length > 0) {
            this.rastreabilidades = response.data;
          } else {
            console.error("Nenhum registro de rastreabilidade encontrado.");
          }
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
    async buscarDados() {
      try {
        // Montar array com os tipos de arquivo selecionados
        const tiposArquivoSelecionados = [];
        if (this.filtros.tiposArquivo.projeto) tiposArquivoSelecionados.push('projeto');
        if (this.filtros.tiposArquivo.teste) tiposArquivoSelecionados.push('teste');
        if (this.filtros.tiposArquivo.manutencao) tiposArquivoSelecionados.push('manutencao');
        if (this.filtros.tiposArquivo.documentos) tiposArquivoSelecionados.push('documentos');

        // Montar objeto de parâmetros apenas com valores não vazios
        const params = {
          limit: 1000,
        };

        // Verificar se há busca por range
        const temRangeInicial = this.filtros.range.numeroSerieInicial;
        const temQuantidade = this.filtros.range.quantidade;
        const temRangeFinal = this.filtros.range.numeroSerieFinal;

        // Se há busca por range, usar lógica de range e ignorar numeroSerie
        if (temRangeInicial && (temQuantidade || temRangeFinal)) {
          params.range_inicial = this.filtros.range.numeroSerieInicial;
          
          if (temQuantidade) {
            params.range_quantidade = this.filtros.range.quantidade;
          } else if (temRangeFinal) {
            params.range_final = this.filtros.range.numeroSerieFinal;
          }
        } else {
          // Busca normal - adicionar filtros apenas se tiverem valor
          if (this.filtros.numeroSerie) {
            params.id = this.filtros.numeroSerie;
          }
        }

        if (this.filtros.pa) {
          params.pa = this.filtros.pa;
        }
        if (this.filtros.pv) {
          params.pv = this.filtros.pv;
        }
        if (this.filtros.of) {
          params.codigo_oferta = this.filtros.of;
        }

        // Adicionar filtro de tipos de arquivo apenas se houver seleções
        if (tiposArquivoSelecionados.length > 0) {
          params.file_types = tiposArquivoSelecionados;
        }

        const response = await axios.get(`${process.env.VUE_APP_API_BASE_URL}/rastreabilidade_friendly`, {
          params: params,
          paramsSerializer: {
            indexes: null // Serializa arrays como file_types[]=projeto&file_types[]=teste
          }
        });

        if (response.data) {
          if (response.data.length > 0)
            this.rastreabilidades = response.data;
          else
            this.rastreabilidades = [];
          if(this.filtros.numeroSerie || this.filtros.pa || this.filtros.pv || this.filtros.of || tiposArquivoSelecionados.length > 0)
            this.table_title = "Resultados da busca";
          else
            this.table_title = "Últimos registros de rastreabilidade";
        }
      } catch (error) {
        console.error("Erro ao buscar dados:", error);
      }
    },
    limparNumeroSerie() {
      // Se começou a preencher a busca por range, limpa o campo de número de série único
      if (this.filtros.range.numeroSerieInicial) {
        this.filtros.numeroSerie = null;
      }
    },
    limparQuantidade() {
      // Se preencheu o número de série final, limpa a quantidade
      if (this.filtros.range.numeroSerieFinal) {
        this.filtros.range.quantidade = null;
      }
    },
    limparNumeroSerieFinal() {
      // Se preencheu a quantidade, limpa o número de série final
      if (this.filtros.range.quantidade) {
        this.filtros.range.numeroSerieFinal = null;
      }
    },
    exportarParaExcel() {
      try {
        // Construir os mesmos parâmetros da busca
        const tiposArquivoSelecionados = [];
        if (this.filtros.tiposArquivo.projeto) tiposArquivoSelecionados.push('projeto');
        if (this.filtros.tiposArquivo.teste) tiposArquivoSelecionados.push('teste');
        if (this.filtros.tiposArquivo.manutencao) tiposArquivoSelecionados.push('manutencao');
        if (this.filtros.tiposArquivo.documentos) tiposArquivoSelecionados.push('documentos');

        const params = {
          limit: 10000, // Aumentar limite para exportação
        };

        // Aplicar os mesmos filtros da busca
        const temRangeInicial = this.filtros.range.numeroSerieInicial;
        const temQuantidade = this.filtros.range.quantidade;
        const temRangeFinal = this.filtros.range.numeroSerieFinal;

        if (temRangeInicial && (temQuantidade || temRangeFinal)) {
          params.range_inicial = this.filtros.range.numeroSerieInicial;
          
          if (temQuantidade) {
            params.range_quantidade = this.filtros.range.quantidade;
          } else if (temRangeFinal) {
            params.range_final = this.filtros.range.numeroSerieFinal;
          }
        } else {
          if (this.filtros.numeroSerie) {
            params.id = this.filtros.numeroSerie;
          }
        }

        if (this.filtros.pa) {
          params.pa = this.filtros.pa;
        }
        if (this.filtros.pv) {
          params.pv = this.filtros.pv;
        }
        if (this.filtros.of) {
          params.codigo_oferta = this.filtros.of;
        }

        if (tiposArquivoSelecionados.length > 0) {
          params.file_types = tiposArquivoSelecionados;
        }

        // Buscar os dados completos do endpoint de exportação
        axios.get(`${process.env.VUE_APP_API_BASE_URL}/rastreabilidade_export`, {
          params: params,
          paramsSerializer: {
            indexes: null
          }
        })
        .then((response) => {
          if (!response.data || response.data.length === 0) {
            alert('Nenhum dado para exportar.');
            return;
          }

          // Preparar os dados para exportação com todos os campos
          const dadosExportacao = response.data.map(item => ({
            'ID': item.id || '',
            'Data de Geração': item.data_geracao || '',
            'Responsável Criação': item.responsavel_criacao || '',
            'Responsável Modificação': item.responsavel_modificacao || '',
            'Cliente Nome': item.nome || '',
            'Cliente Nome Fantasia': item.nome_fantasia || '',
            'CNPJ': item.cnpj || '',
            'Representante': item.representante || '',
            'Situação': item.situacao || '',
            'Produto': item.produto || '',
            'Ref Sistema (Produto)': item.ref_sistema || '',
            'NCM': item.ncm || '',
            'PV': item.pv || '',
            'OP': item.op || '',
            'OF': item.of || '',
            'Código NET': item.codigo_net || '',
            'Ref Sistema (Rastreabilidade)': item.rastreabilidade_ref_sistema || '',
            'Obra Alocada': item.obra_alocada || '',
            'Nº Fatura': item.n_fatura || '',
            'Data Enviado': item.data_enviado || '',
            'Garantia Dias': item.garantia_dias || '',
            'Expira Garantia': item.expira_garantia || '',
            'Status Garantia': item.status_garantia || '',
            'Condição Garantia': item.condicao_garantia || '',
            'Criado em': item.created_at || '',
            'Atualizado em': item.updated_at || ''
          }));

          // Criar uma nova planilha
          const worksheet = XLSX.utils.json_to_sheet(dadosExportacao);

          // Ajustar largura das colunas
          const colWidths = [
            { wch: 10 },  // ID
            { wch: 15 },  // Data de Geração
            { wch: 25 },  // Responsável Criação
            { wch: 25 },  // Responsável Modificação
            { wch: 30 },  // Cliente Nome
            { wch: 30 },  // Cliente Nome Fantasia
            { wch: 18 },  // CNPJ
            { wch: 25 },  // Representante
            { wch: 15 },  // Situação
            { wch: 40 },  // Produto
            { wch: 20 },  // Ref Sistema (Produto)
            { wch: 12 },  // NCM
            { wch: 10 },  // PV
            { wch: 15 },  // OP
            { wch: 15 },  // OF
            { wch: 15 },  // Código NET
            { wch: 25 },  // Ref Sistema (Rastreabilidade)
            { wch: 25 },  // Obra Alocada
            { wch: 15 },  // Nº Fatura
            { wch: 15 },  // Data Enviado
            { wch: 15 },  // Garantia Dias
            { wch: 15 },  // Expira Garantia
            { wch: 20 },  // Status Garantia
            { wch: 25 },  // Condição Garantia
            { wch: 20 },  // Criado em
            { wch: 20 }   // Atualizado em
          ];
          worksheet['!cols'] = colWidths;

          // Criar um novo workbook e adicionar a planilha
          const workbook = XLSX.utils.book_new();
          XLSX.utils.book_append_sheet(workbook, worksheet, 'Rastreabilidades');

          // Gerar nome do arquivo com data e hora
          const agora = new Date();
          const dataHora = agora.toISOString().slice(0, 19).replace(/:/g, '-');
          const nomeArquivo = `rastreabilidades_completo_${dataHora}.xlsx`;

          // Fazer o download do arquivo
          XLSX.writeFile(workbook, nomeArquivo);
        })
        .catch((error) => {
          console.error("Erro ao buscar dados para exportação:", error);
          alert("Erro ao buscar dados para exportação. Por favor, tente novamente.");
        });
      } catch (error) {
        console.error("Erro ao exportar para Excel:", error);
        alert("Erro ao gerar arquivo Excel. Por favor, tente novamente.");
      }
    }
  },
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}

/* Animação do collapse */
.collapse-enter-active, .collapse-leave-active {
  transition: all 0.3s ease;
  max-height: 200px;
  overflow: hidden;
}

.collapse-enter-from, .collapse-leave-to {
  max-height: 0;
  opacity: 0;
}

.collapse-enter-to, .collapse-leave-from {
  max-height: 200px;
  opacity: 1;
}

/* Estilo do botão de toggle */
.btn-link {
  color: #344767;
  font-weight: 600;
}

.btn-link:hover {
  color: #cb0c9f;
}

.btn-link i {
  font-size: 0.875rem;
  transition: transform 0.3s ease;
}
</style>
