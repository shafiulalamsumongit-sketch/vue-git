import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import UsersView from '../views/UsersView.vue'
import AboutView from '../views/AboutView.vue'
import DashboardView from '../views/DashboardView.vue'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import QuoteView from '../views/QuoteView.vue'
import ContactForm from '../views/ContactForm.vue'
import ProductFilter from '../views/ProductFilter.vue'
import ProductsView from '../views/ProductsView.vue'
import ProductDetails from '../components/ProductDetails.vue'

const routes = [
  // Auth routes (no sidebar layout)
  { path: '/login', name: 'login', component: LoginView, meta: { auth: true } },
  { path: '/register', name: 'register', component: RegisterView, meta: { auth: true } },
  {
    path: '/quote',
    name: 'Quote',
    component: QuoteView
  },
{
    path: '/contactform',
    name: 'ContactForm',
    component: ContactForm
  },{
    path: '/productfilter',
    name: 'ProductFilter',
    component: ProductFilter
  },
   {
    path: '/productsview',
    name: 'ProductsView',
    component: ProductsView
  },
  {
    path: '/product/:id',
    component: ProductDetails
  },
  // App routes (with sidebar layout)
  { path: '/', name: 'home', component: HomeView },
  { path: '/dashboard', name: 'dashboard', component: DashboardView },
  { path: '/users', name: 'users', component: UsersView },
  { path: '/about', name: 'about', component: AboutView },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
