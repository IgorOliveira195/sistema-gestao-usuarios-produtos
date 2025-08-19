<template>
  <v-container fluid>
    <!-- Cabeçalho da página -->
    <v-row class="mb-6">
      <v-col cols="12">
        <div class="d-flex align-center mb-2">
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
          <h1 class="text-h4 font-weight-bold text-primary">
            Lista de Usuários
          </h1>
        </div>
        <p class="text-body-1 text-medium-emphasis">
          Gerencie os usuários do sistema
        </p>
      </v-col>
    </v-row>

    <!-- Campo de filtro -->
    <v-row class="mb-4">
      <v-col cols="12" md="4">
        <v-text-field
          v-model="filtroNome"
          label="Filtrar por nome"
          variant="outlined"
          prepend-icon="mdi-account"
          clearable
          @input="aplicarFiltro"
          placeholder="Digite o nome para filtrar..."
        ></v-text-field>
      </v-col>
      <v-col cols="12" md="4">
        <v-text-field
          v-model="filtroCpf"
          label="Filtrar por CPF"
          variant="outlined"
          prepend-icon="mdi-card-account-details"
          clearable
          @input="aplicarFiltro"
          placeholder="Digite o CPF para filtrar..."
        ></v-text-field>
      </v-col>
      <v-col cols="12" md="4" class="d-flex align-center justify-space-between">
        <v-btn
          color="secondary"
          variant="outlined"
          @click="limparFiltro"
        >
          Limpar Filtros
        </v-btn>
        <v-btn
          color="primary"
          variant="elevated"
          prepend-icon="mdi-plus"
          @click="abrirModalNovoUsuario"
        >
          Novo Usuário
        </v-btn>
      </v-col>
    </v-row>

    <!-- Tabela de usuários -->
    <v-row>
      <v-col cols="12">
        <v-card elevation="2">
          <v-data-table
            :headers="headers"
            :items="usuarios"
            :loading="carregando"
            :items-per-page="10"
            class="elevation-1"
          >
            <!-- Loading state -->
            <template v-slot:loading>
              <v-skeleton-loader
                type="table-row@10"
              ></v-skeleton-loader>
            </template>

            <!-- Empty state -->
            <template v-slot:no-data>
              <div class="text-center py-8">
                <v-icon size="64" color="grey-lighten-1" class="mb-3">
                  mdi-account-off
                </v-icon>
                <div class="text-h6 text-grey">Nenhum usuário encontrado</div>
              </div>
            </template>

            <template v-slot:item.acoes="{ item }">
              <v-btn
                icon="mdi-pencil"
                size="small"
                color="primary"
                variant="text"
                @click="editarUsuario(item)"
                class="me-1"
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
                @click="deletarUsuario(item)"
              >
                <v-icon>mdi-delete</v-icon>
                <v-tooltip activator="parent" location="top">
                  Excluir
                </v-tooltip>
              </v-btn>
            </template>
          </v-data-table>
        </v-card>
      </v-col>
    </v-row>

    <!-- Modal de Edição/Criação -->
    <v-dialog v-model="modalAberto" max-width="600px" persistent>
      <v-card>
        <v-card-title class="text-h5 pa-4">
          {{ isEdit ? 'Editar Usuário' : 'Novo Usuário' }}
        </v-card-title>

        <v-card-text class="pa-4">
          <v-form>
            <v-row>
              <v-col cols="12">
                <v-text-field
                  v-model="form.nome"
                  label="Nome completo *"
                  variant="outlined"
                  required
                  color="primary"
                ></v-text-field>
              </v-col>

              <v-col cols="12" md="6">
                <v-text-field
                  v-model="form.cpf"
                  label="CPF *"
                  variant="outlined"
                  required
                  color="primary"
                ></v-text-field>
              </v-col>

              <v-col cols="12" md="6">
                <v-text-field
                  v-model="form.email"
                  label="E-mail *"
                  variant="outlined"
                  type="email"
                  required
                  color="primary"
                ></v-text-field>
              </v-col>

              <v-col cols="12" md="6">
                <v-text-field
                  v-model="form.senha"
                  label="Senha"
                  variant="outlined"
                  type="password"
                  :required="!isEdit"
                  :hint="isEdit ? 'Deixe em branco para manter a senha atual' : 'Senha obrigatória para novos usuários'"
                  color="primary"
                ></v-text-field>
              </v-col>
            </v-row>
          </v-form>
        </v-card-text>

        <v-card-actions class="pa-4">
          <v-spacer></v-spacer>
          <v-btn
            color="grey-darken-1"
            variant="text"
            @click="fecharModal"
          >
            Cancelar
          </v-btn>
          <v-btn
            color="primary"
            @click="salvarUsuario"
            :loading="salvando"
          >
            {{ isEdit ? 'Atualizar' : 'Cadastrar' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-container>
</template>

<script setup>
import { ref, onMounted, reactive } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/axios'
import Swal from 'sweetalert2'

const router = useRouter()

// Estado para armazenar dados
const usuarios = ref([])
const carregando = ref(false)
const filtroNome = ref('')
const filtroCpf = ref('')

// Estado do modal
const modalAberto = ref(false)
const isEdit = ref(false)
const salvando = ref(false)

// Formulário
const form = reactive({
  nome: '',
  cpf: '',
  email: '',
  senha: '',
  usuarioId: null
})

// Headers da tabela
const headers = [
  { title: 'Nome', key: 'nome', sortable: true },
  { title: 'CPF', key: 'cpf', sortable: true },
  { title: 'E-mail', key: 'email', sortable: true },
  { title: 'Data Cadastro', key: 'created_at_br', sortable: true },
  { title: 'Ações', key: 'acoes', sortable: false, width: '120px' }
]

// API Functions
const filtrarUsuarios = async (filtros = {}) => {
  const params = new URLSearchParams()
  if (filtros.nome) params.append('nome', filtros.nome)
  if (filtros.cpf) params.append('cpf', filtros.cpf)
  if (filtros.per_page) params.append('per_page', filtros.per_page)

  const response = await api.get('/users', { params })
  return response.data
}



const atualizarUsuario = async (id, dados) => {
  try {
    salvando.value = true
    await api.put(`/users/${id}`, dados)

    Swal.fire({
      icon: 'success',
      title: 'Usuário atualizado com sucesso!',
      timer: 2000,
      showConfirmButton: false,
      customClass: {
        container: 'swal-high-z-index'
      }
    })

    fecharModal()
    await carregarUsuarios()

  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: error.response?.data?.message || 'Erro ao atualizar usuário',
      customClass: {
        container: 'swal-high-z-index'
      }
    })
  } finally {
    salvando.value = false
  }
}



// ========================================
// FUNÇÕES DA INTERFACE
// ========================================

// Carregar usuários para a tabela (sempre todos)
const carregarUsuarios = async () => {
  try {
    carregando.value = true

    const response = await api.get('/users')
    usuarios.value = response.data.data.data

  } catch (error) {
    console.error('Erro ao carregar usuários:', error)
    usuarios.value = []
  } finally {
    carregando.value = false
  }
}

// Aplicar filtro por nome e/ou CPF
const aplicarFiltro = async () => {
  try {
    carregando.value = true

    // Verifica se há algum filtro ativo
    const temFiltroNome = filtroNome.value.trim()
    const temFiltroCpf = filtroCpf.value.trim()

    if (temFiltroNome || temFiltroCpf) {
      // Se tem algum filtro, usa filtrarUsuarios
      const filtros = {}
      if (temFiltroNome) filtros.nome = filtroNome.value
      if (temFiltroCpf) filtros.cpf = filtroCpf.value

      const resultado = await filtrarUsuarios(filtros)
      usuarios.value = resultado.data.data
    } else {
      // Se não tem filtro, carrega todos
      await carregarUsuarios()
    }
  } catch (error) {
    console.error('Erro ao aplicar filtro:', error)
    usuarios.value = []
  } finally {
    carregando.value = false
  }
}

// Limpar filtros e carregar todos
const limparFiltro = async () => {
  filtroNome.value = ''
  filtroCpf.value = ''
  await carregarUsuarios()
}

// Função para editar usuário
const editarUsuario = async (usuario) => {
  try {
    carregando.value = true

    // Busca dados atualizados do usuário
    const response = await api.get(`/users/${usuario.id}`)
    const dadosUsuario = response.data.data

    // Preenche o formulário
    Object.assign(form, {
      ...dadosUsuario,
      senha: '',
      usuarioId: dadosUsuario.id
    })

    // Abre modal
    isEdit.value = true
    modalAberto.value = true

  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: 'Não foi possível carregar os dados do usuário',
      customClass: {
        container: 'swal-high-z-index'
      }
    })
  } finally {
    carregando.value = false
  }
}



// Função para deletar usuário
const deletarUsuario = async (usuario) => {
  const result = await Swal.fire({
    title: 'Confirmar exclusão',
    text: `Tem certeza que deseja excluir o usuário ${usuario.nome}?`,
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
      await api.delete(`/users/${usuario.id}`)

      Swal.fire({
        icon: 'success',
        title: 'Usuário excluído!',
        text: 'O usuário foi removido com sucesso.',
        timer: 2000,
        showConfirmButton: false,
        customClass: {
          container: 'swal-high-z-index'
        }
      })

      await carregarUsuarios()

    } catch (error) {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: error.response?.data?.message || 'Erro ao excluir usuário',
        customClass: {
          container: 'swal-high-z-index'
        }
      })
    }
  }
}

// Funções do modal
const abrirModalNovoUsuario = () => {
  // Limpa o formulário
  form.nome = ''
  form.cpf = ''
  form.email = ''
  form.senha = ''
  form.usuarioId = null

  // Abre modal em modo criação
  isEdit.value = false
  modalAberto.value = true
}

const fecharModal = () => {
  modalAberto.value = false
  isEdit.value = false
  // Limpa o formulário
  form.nome = ''
  form.cpf = ''
  form.email = ''
  form.senha = ''
  form.usuarioId = null
}

const salvarUsuario = async () => {
  try {
    salvando.value = true

    if (isEdit.value) {
      // Editar usuário existente
      await atualizarUsuario(form.usuarioId, form)
    } else {
      // Criar novo usuário
      await api.post('/users', form)

      Swal.fire({
        icon: 'success',
        title: 'Usuário cadastrado!',
        text: 'O usuário foi criado com sucesso.',
        timer: 2000,
        showConfirmButton: false,
        customClass: {
          container: 'swal-high-z-index'
        }
      })

      fecharModal()
      await carregarUsuarios()
    }

  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: error.response?.data?.message || 'Erro ao salvar usuário',
      customClass: {
        container: 'swal-high-z-index'
      }
    })
  } finally {
    salvando.value = false
  }
}

// Função para voltar ao dashboard
const voltarDashboard = () => {
  router.push('/')
}

// Carregar usuários ao montar o componente
onMounted(() => {
  carregarUsuarios()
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

