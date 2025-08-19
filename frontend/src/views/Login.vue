<template>
  <v-container fluid class="fill-height">
    <v-row justify="center" align="center">
      <v-col cols="12" md="6" lg="4">
        <v-card class="pa-8" elevation="8">
          <v-card-title class="text-h4 text-center text-primary mb-6">
            Entrar no Sistema
          </v-card-title>

          <v-form @submit.prevent="login">
            <v-text-field
              v-model="form.email"
              label="E-mail *"
              type="email"
              variant="outlined"
              prepend-icon="mdi-email"
              :error="!!errors.email"
              :error-messages="errors.email"
              :disabled="carregando"
              color="primary"
              class="mb-4"
            ></v-text-field>

            <v-text-field
              v-model="form.senha"
              label="Senha *"
              type="password"
              variant="outlined"
              prepend-icon="mdi-lock"
              :error="!!errors.senha"
              :error-messages="errors.senha"
              :disabled="carregando"
              color="primary"
              class="mb-6"
            ></v-text-field>

            <v-btn
              type="submit"
              color="primary"
              size="large"
              block
              :loading="carregando"
              :disabled="carregando"
              class="mb-4"
            >
              <v-progress-circular
                v-if="carregando"
                indeterminate
                size="20"
                width="2"
                class="me-2"
              ></v-progress-circular>
              {{ carregando ? 'Entrando...' : 'Entrar' }}
            </v-btn>
          </v-form>

          <v-divider class="my-6"></v-divider>

          <div class="text-center">
            <p class="text-body-2 text-medium-emphasis">
              Sistema de Cadastro de Usuários e Produtos
            </p>
          </div>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/axios'
import Swal from 'sweetalert2'

const router = useRouter()

// Estado do formulário
const carregando = ref(false)
const form = reactive({
  email: '',
  senha: ''
})

// Estados de erro
const errors = reactive({
  email: '',
  senha: ''
})

// Função para limpar erros
const limparErros = () => {
  errors.email = ''
  errors.senha = ''
}

// Função para validar campos
const validarCampos = () => {
  let valido = true
  limparErros()

  if (!form.email.trim()) {
    errors.email = 'Campo obrigatório'
    valido = false
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
    errors.email = 'E-mail inválido'
    valido = false
  }

  if (!form.senha) {
    errors.senha = 'Campo obrigatório'
    valido = false
  }

  return valido
}

// Função de login
const login = async () => {
  if (!validarCampos()) {
    return
  }

  carregando.value = true
  try {
    const response = await api.post('/login', form)

    if (response.data.success) {
      // Armazenar token no localStorage
      localStorage.setItem('auth_token', response.data.data.token)
      localStorage.setItem('user_data', JSON.stringify(response.data.data.user))

      // Configurar header Authorization para próximas requisições
      api.defaults.headers.common['Authorization'] = `Bearer ${response.data.data.token}`

      Swal.fire({
        icon: 'success',
        title: 'Login realizado!',
        text: response.data.message,
        timer: 1500,
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false
      }).then(() => {
        // Redirecionar para home
        router.push('/')
      })
    }

  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro no Login',
      text: error.response?.data?.message || 'Erro ao realizar login'
    })
  } finally {
    carregando.value = false
  }
}
</script>

<style scoped>
.v-container {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
}

.v-card {
  border-radius: 16px;
}
</style>
