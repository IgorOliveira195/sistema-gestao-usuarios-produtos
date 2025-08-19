<template>
  <v-app>
    <!-- Navbar só aparece em rotas autenticadas -->
    <Navbar v-if="showNavbar" />

    <v-main>
      <router-view />
    </v-main>
  </v-app>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute } from 'vue-router'
import Navbar from './components/Navbar.vue'

const route = useRoute()

// Controla se deve mostrar o navbar
const showNavbar = computed(() => {
  // Não mostrar navbar na tela de login
  return route.name !== 'Login'
})
</script>
