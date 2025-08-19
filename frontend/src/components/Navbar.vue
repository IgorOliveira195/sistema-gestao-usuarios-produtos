<template>
  <v-app-bar app color="black" dark class="px-5">
    <div class="d-flex align-center">
      <v-btn
        class="me-3"
        color="white"
        variant="elevated"
        @click="navigateToUsers"
      >
        <v-icon start>mdi-account-multiple</v-icon>
        <span class="text-green font-weight-bold">Cadastro de Usuários</span>
      </v-btn>

      <v-btn
        color="white"
        variant="elevated"
        @click="navigateToProducts"
      >
        <v-icon start>mdi-package-variant</v-icon>
        <span class="text-green font-weight-bold">Cadastro de Produtos</span>
      </v-btn>
    </div>

            <v-spacer></v-spacer>

        <v-menu offset-y>
          <template v-slot:activator="{ props }">
            <v-btn
              v-bind="props"
              variant="text"
              class="text-white"
            >
              <div class="d-flex flex-column align-end me-2">
                <div class="text-subtitle-1 font-weight-medium">
                  {{ userName }}
                </div>
                <div class="text-caption">
                  {{ userEmail }}
                </div>
              </div>
              <v-icon>mdi-chevron-down</v-icon>
            </v-btn>
          </template>

          <v-list>
            <v-list-item @click="logout" :disabled="carregandoLogout">
              <v-list-item-title>
                <v-progress-circular
                  v-if="carregandoLogout"
                  indeterminate
                  size="16"
                  width="2"
                  class="me-2"
                ></v-progress-circular>
                <v-icon v-else start>mdi-logout</v-icon>
                {{ carregandoLogout ? 'Saindo...' : 'Sair' }}
              </v-list-item-title>
            </v-list-item>
          </v-list>
        </v-menu>
  </v-app-bar>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/axios'
import Swal from 'sweetalert2'

const router = useRouter()

// Estados
const carregandoLogout = ref(false)

// Dados do usuário logado
const userData = ref(JSON.parse(localStorage.getItem('user_data') || '{}'))
const userName = ref(userData.value.nome || 'Usuário')
const userEmail = ref(userData.value.email || 'email@exemplo.com')

const navigateToUsers = () => {
  router.push('/users')
}

const navigateToProducts = () => {
  router.push('/products')
}

const logout = async () => {
  carregandoLogout.value = true

  try {
    // Chamar API de logout
    await api.post('/logout')

    // Limpar dados locais
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user_data')

    Swal.fire({
      icon: 'success',
      title: 'Logout realizado!',
      text: 'Você foi desconectado com sucesso.',
      timer: 1500,
      showConfirmButton: false
    }).then(() => {
      // Redirecionar para login
      router.push('/login')
    })

  } catch (error) {
    // Mesmo com erro na API, fazer logout local
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user_data')
    router.push('/login')
  } finally {
    carregandoLogout.value = false
  }
}
</script>
