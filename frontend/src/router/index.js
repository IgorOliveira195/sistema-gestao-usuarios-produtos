import { createRouter, createWebHistory } from 'vue-router'
import Home from '../views/Home.vue'
import Users from '../views/Users.vue'
import Products from '../views/Products.vue'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue')
  },
  {
    path: '/',
    name: 'Home',
    component: Home,
    meta: { requiresAuth: true }
  },
  {
    path: '/users',
    name: 'Users',
    component: Users,
    meta: { requiresAuth: true }
  },
  {
    path: '/products',
    name: 'Products',
    component: Products,
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

// Guard de autenticação
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('auth_token')

  // Se a rota requer autenticação
  if (to.matched.some(record => record.meta.requiresAuth)) {
    if (!token) {
      // Não tem token, redireciona para login
      next('/login')
    } else {
      // Tem token, continua
      next()
    }
  } else {
    // Rota não requer autenticação
    if (to.path === '/login' && token) {
      // Já logado tentando acessar login, redireciona para home
      next('/')
    } else {
      next()
    }
  }
})

export default router
