<template>
  <v-container fluid>
    <v-row class="mb-6">
      <v-col cols="12">
        <h1 class="text-h3 text-primary text-center mb-2">
          Dashboard
        </h1>
        <p class="text-h6 text-medium-emphasis text-center">
          Bem-vindo ao sistema de gestão
        </p>
      </v-col>
    </v-row>

    <v-row justify="center">
      <v-col cols="12" md="6" lg="4">
        <v-card
          color="primary"
          class="pa-6 text-center"
          elevation="8"
          :loading="carregandoProdutos"
        >
          <v-icon size="80" color="white" class="mb-4">
            mdi-package-variant
          </v-icon>
          <v-card-title class="text-h3 text-white mb-2">
            {{ carregandoProdutos ? '...' : totalProdutos }}
          </v-card-title>
          <v-card-subtitle class="text-h6 text-white">
            Total de Produtos
          </v-card-subtitle>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/axios'

// Estados
const carregandoProdutos = ref(false)
const totalProdutos = ref(0)

// Função para buscar total de produtos do usuário logado
const buscarTotalProdutos = async () => {
  try {
    carregandoProdutos.value = true
    const response = await api.get('/products')

    if (response.data.success) {
      totalProdutos.value = response.data.data.length
    }
  } catch (error) {
    console.error('Erro ao buscar total de produtos:', error)
    totalProdutos.value = 0
  } finally {
    carregandoProdutos.value = false
  }
}



// Carregar dados ao montar o componente
onMounted(() => {
  buscarTotalProdutos()
})
</script>

<style scoped>
/* Estilos para o dashboard */
</style>
