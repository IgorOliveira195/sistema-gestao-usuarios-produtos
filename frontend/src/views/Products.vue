<template>
  <v-container>
    <v-row>
      <v-col cols="12">
                <v-card>
          <v-card-title class="d-flex align-center justify-space-between">
            <div class="d-flex align-center">
              <v-btn
                icon="mdi-arrow-left"
                variant="text"
                @click="voltarDashboard"
                class="me-2"
              >
                <v-icon>mdi-arrow-left</v-icon>
                <v-tooltip activator="parent" location="top">
                  Voltar ao Dashboard
                </v-tooltip>
              </v-btn>
              <span class="text-h5">Produtos</span>
            </div>
            <v-btn
              color="primary"
              @click="abrirModalNovoProduto"
              prepend-icon="mdi-plus"
            >
              Novo Produto
            </v-btn>
          </v-card-title>

          <v-card-text>
            <v-row>
              <v-col cols="12" md="6">
                <v-text-field
                  v-model="filtro"
                  label="Filtrar por nome do produto"
                  prepend-icon="mdi-magnify"
                  variant="outlined"
                  clearable
                  @input="aplicarFiltro"
                />
              </v-col>
            </v-row>

            <v-data-table
              :headers="headers"
              :items="produtosFiltrados"
              :loading="carregando"
              class="elevation-1"
              no-data-text="Nenhum produto encontrado"
              loading-text="Carregando produtos..."
            >
              <template v-slot:item.preco="{ item }">
                {{ formatarPreco(item.preco) }}
              </template>

              <template v-slot:item.acoes="{ item }">
                <v-btn
                  icon="mdi-pencil"
                  size="small"
                  color="primary"
                  variant="text"
                  @click="editarProduto(item)"
                  :loading="carregando"
                >
                  <v-icon>mdi-pencil</v-icon>
                  <v-tooltip activator="parent" location="top">
                    Editar
                  </v-tooltip>
                </v-btn>

                <v-btn
                  icon="mdi-delete"
                  size="small"
                  color="error"
                  variant="text"
                  @click="deletarProduto(item)"
                  :loading="carregando"
                >
                  <v-icon>mdi-delete</v-icon>
                  <v-tooltip activator="parent" location="top">
                    Excluir
                  </v-tooltip>
                </v-btn>
              </template>
            </v-data-table>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-dialog v-model="modalAberto" max-width="600px">
      <v-card>
        <v-card-title>
          <span class="text-h5">{{ isEdit ? 'Editar Produto' : 'Novo Produto' }}</span>
        </v-card-title>

        <v-card-text>
          <v-form>
            <v-row>
              <v-col cols="12">
                <v-text-field
                  v-model="form.nome"
                  label="Nome do Produto *"
                  variant="outlined"
                  :error="!!errors.nome"
                  :error-messages="errors.nome"
                  :disabled="salvando"
                />
              </v-col>

              <v-col cols="12" md="6">
                <v-text-field
                  v-model="form.preco"
                  label="Preço *"
                  variant="outlined"
                  type="number"
                  step="0.01"
                  min="0"
                  prefix="R$"
                  :error="!!errors.preco"
                  :error-messages="errors.preco"
                  :disabled="salvando"
                />
              </v-col>

              <v-col cols="12">
                <v-textarea
                  v-model="form.descricao"
                  label="Descrição"
                  variant="outlined"
                  rows="3"
                  :error="!!errors.descricao"
                  :error-messages="errors.descricao"
                  :disabled="salvando"
                />
              </v-col>
            </v-row>
          </v-form>
        </v-card-text>

        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            color="grey"
            variant="text"
            @click="fecharModal"
            :disabled="salvando"
          >
            Cancelar
          </v-btn>
          <v-btn
            color="primary"
            @click="salvarProduto"
            :loading="salvando"
            :disabled="salvando"
          >
            {{ isEdit ? 'Atualizar' : 'Cadastrar' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/axios'
import Swal from 'sweetalert2'

const router = useRouter()

const carregando = ref(false)
const salvando = ref(false)
const modalAberto = ref(false)
const isEdit = ref(false)

const produtos = ref([])
const filtro = ref('')

const form = reactive({
  nome: '',
  preco: '',
  descricao: '',
  produtoId: null
})

const errors = reactive({
  nome: '',
  preco: '',
  descricao: ''
})

const headers = [
  { title: 'Nome', value: 'nome', key: 'nome' },
  { title: 'Preço', value: 'preco', key: 'preco' },
  { title: 'Descrição', value: 'descricao', key: 'descricao' },
  { title: 'Data Cadastro', value: 'created_at_br', key: 'created_at_br' },
  { title: 'Ações', value: 'acoes', key: 'acoes', sortable: false }
]

const produtosFiltrados = computed(() => {
  if (!filtro.value) {
    return produtos.value
  }

  return produtos.value.filter(produto =>
    produto.nome.toLowerCase().includes(filtro.value.toLowerCase())
  )
})

const aplicarFiltro = () => {
}

const carregarProdutos = async () => {
  try {
    carregando.value = true
    const response = await api.get('/products')

    if (response.data.success) {
      produtos.value = response.data.data
    }
  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: 'Erro ao carregar produtos',
      customClass: {
        container: 'swal-high-z-index'
      }
    })
  } finally {
    carregando.value = false
  }
}

const abrirModalNovoProduto = () => {
  form.nome = ''
  form.preco = ''
  form.descricao = ''
  form.produtoId = null

  limparErros()

  isEdit.value = false
  modalAberto.value = true
}

const editarProduto = async (produto) => {
  try {
    carregando.value = true

    const response = await api.get(`/products/${produto.id}`)
    const dadosProduto = response.data.data

    Object.assign(form, {
      ...dadosProduto,
      produtoId: dadosProduto.id
    })

    limparErros()

    isEdit.value = true
    modalAberto.value = true

  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: 'Não foi possível carregar os dados do produto',
      customClass: {
        container: 'swal-high-z-index'
      }
    })
  } finally {
    carregando.value = false
  }
}

const salvarProduto = async () => {
  try {
    salvando.value = true
    limparErros()

    if (isEdit.value) {
      await atualizarProduto(form.produtoId, form)
    } else {
      await api.post('/products', {
        nome: form.nome,
        preco: parseFloat(form.preco),
        descricao: form.descricao
      })

      Swal.fire({
        icon: 'success',
        title: 'Produto cadastrado!',
        text: 'O produto foi criado com sucesso.',
        timer: 2000,
        showConfirmButton: false,
        customClass: {
          container: 'swal-high-z-index'
        }
      })

      fecharModal()
      await carregarProdutos()
    }

  } catch (error) {
    if (error.response?.status === 422) {
      const validationErrors = error.response.data.errors || {}
      Object.keys(validationErrors).forEach(field => {
        if (errors.hasOwnProperty(field)) {
          errors[field] = validationErrors[field][0]
        }
      })
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: error.response?.data?.message || 'Erro ao salvar produto',
        customClass: {
          container: 'swal-high-z-index'
        }
      })
    }
  } finally {
    salvando.value = false
  }
}

const atualizarProduto = async (id, dados) => {
  try {
    await api.put(`/products/${id}`, {
      nome: dados.nome,
      preco: parseFloat(dados.preco),
      descricao: dados.descricao
    })

    Swal.fire({
      icon: 'success',
      title: 'Produto atualizado!',
      text: 'O produto foi atualizado com sucesso.',
      timer: 2000,
      showConfirmButton: false,
      customClass: {
        container: 'swal-high-z-index'
      }
    })

    fecharModal()
    await carregarProdutos()

  } catch (error) {
    if (error.response?.status === 422) {
      const validationErrors = error.response.data.errors || {}
      Object.keys(validationErrors).forEach(field => {
        if (errors.hasOwnProperty(field)) {
          errors[field] = validationErrors[field][0]
        }
      })
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: error.response?.data?.message || 'Erro ao atualizar produto',
        customClass: {
          container: 'swal-high-z-index'
        }
      })
    }
  }
}

const deletarProduto = async (produto) => {
  const result = await Swal.fire({
    title: 'Confirmar exclusão',
    text: `Tem certeza que deseja excluir o produto ${produto.nome}?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sim, excluir!',
    cancelButtonText: 'Cancelar',
    customClass: {
      container: 'swal-high-z-index'
    }
  })

  if (result.isConfirmed) {
    try {
      await api.delete(`/products/${produto.id}`)

      Swal.fire({
        icon: 'success',
        title: 'Produto excluído!',
        text: 'O produto foi removido com sucesso.',
        timer: 2000,
        showConfirmButton: false,
        customClass: {
          container: 'swal-high-z-index'
        }
      })

      await carregarProdutos()

    } catch (error) {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: error.response?.data?.message || 'Erro ao excluir produto',
        customClass: {
          container: 'swal-high-z-index'
        }
      })
    }
  }
}

const fecharModal = () => {
  modalAberto.value = false
  limparErros()
}

const limparErros = () => {
  errors.nome = ''
  errors.preco = ''
  errors.descricao = ''
}

const formatarPreco = (preco) => {
  return new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL'
  }).format(preco)
}

const voltarDashboard = () => {
  router.push('/')
}

onMounted(() => {
  carregarProdutos()
})
</script>

<style scoped>
:global(.swal2-container) {
  z-index: 10000 !important;
}

:global(.swal2-popup) {
  z-index: 10001 !important;
}

.swal-high-z-index {
  z-index: 10000 !important;
}
</style>
