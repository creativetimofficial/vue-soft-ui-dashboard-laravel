<template>
    <div class="file-manager">
        <div class="file-manager-header">
            <h4>{{ title }}</h4>
        </div>
        <div class="file-manager-body">
            <el-scrollbar>
                <ul class="file-list">
                    <li v-for="(file, index) in localFiles" :key="index" class="file-item">
                        <a :href="file.url" download>{{ file.name }}</a>
                    </li>
                </ul>
            </el-scrollbar>
        </div>
        <div class="file-manager-footer">
            <div class="drop-zone" @drop.prevent="handleDrop" @dragover.prevent>
                <p>Arraste e solte arquivos aqui</p>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    name: "FileManager",
    props: {
        title: {
            type: String,
            required: true,
        },
        type: {
            type: String,
            default: "documentos",
            validator: (value) => ["projeto", "teste", "manutencao", "documentos"].includes(value),
        },
        files: {
            type: Array,
            default: () => [],
        },
        rastreabilidadeId: {
            type: Number,
            required: true,
        },
    },
    data() {
        return {
            localRastreabilidadeId: this.rastreabilidadeId,
            localFiles: [...this.files], // Cria uma cópia da prop `files`
        };
    },
    methods: {
        addFile(filename, link) {
            if (filename) {
                this.localFiles.push({ name: filename, url: link });
                console.log(`Arquivo adicionado: ${filename}, arquivos:`, this.localFiles);
            } else {
                console.warn("O nome do arquivo não pode ser vazio.");
            }
        },
        clear() {
            this.localFiles = [];
        },
        async loadFiles(rastreabilidade_id) {
            this.localRastreabilidadeId = rastreabilidade_id;
            try {
                this.clear();
                const response = await axios.get(`${process.env.VUE_APP_API_BASE_URL}/files/rastreabilidade/${rastreabilidade_id}`);                

                // Atualiza a lista local apenas com os arquivos correspondentes ao tipo atual
                console.log(response);
                this.localFiles = response.data
                    .filter(file => file.type === this.type) // Filtra os arquivos pelo tipo
                    .map(file => ({
                        name: file.friendly_name,
                        url: `${process.env.VUE_APP_API_BASE_URL}/files/download/${rastreabilidade_id}/${file.type}/${file.filename}/${file.friendly_name}`,
                    }));

                console.log("Arquivos carregados com sucesso:", this.localFiles);
            } catch (error) {
                console.error("Erro ao carregar os arquivos:", error);
            }
        },
        async handleDrop(event) {
            const files = event.dataTransfer.files;
            console.log("Arquivos enviados:", files);

            if (!files.length) {
                console.warn("Nenhum arquivo foi arrastado.");
                return;
            }

            for (const file of files) {
                const formData = new FormData();
                formData.append("file", file);
                formData.append("rastreabilidade_id", this.localRastreabilidadeId);
                formData.append("type", this.type);

                try {
                    const response = await axios.post(`${process.env.VUE_APP_API_BASE_URL}/files/upload`, formData, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    });

                    console.log("Upload bem-sucedido:", response.data);

                    // Adiciona o arquivo à lista local
                    const { friendly_name, filename } = response.data.file;
                    this.addFile(friendly_name, `/storage/rastreabilidades/${this.localRastreabilidadeId}/${this.type}/${filename}`);
                } catch (error) {
                    console.error("Erro no upload:", error);
                }
            }
        },
    },
    watch: {
        files: {
            immediate: true,
            handler(newFiles) {
                this.localFiles = [...newFiles]; // Atualiza o estado local quando `files` muda
            },
        },
    },
};
</script>

<style scoped>
.file-manager {
    display: flex;
    flex-direction: column;
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    height: 300px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.file-manager-header {
    background: #f0f0f0;
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

.file-manager-body {
    flex: 1;
    padding: 10px;
    overflow-y: auto;
}

.file-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.file-item {
    padding: 5px 0;
    border-bottom: 1px solid #eee;
}

.file-item:last-child {
    border-bottom: none;
}

.file-item a {
    text-decoration: none;
    color: #007bff;
    font-size: 14px;
}

.file-item a:hover {
    text-decoration: underline;
}

.file-manager-footer {
    padding: 10px;
    background: #f7f7f7;
    text-align: center;
}

.drop-zone {
    border: 2px dashed #ccc;
    border-radius: 4px;
    padding: 20px;
    color: #888;
    background: #fafafa;
    cursor: pointer;
}

.drop-zone:hover {
    background: #f0f0f0;
}
</style>
