<template>
  <div class="max-w-7xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">
      Product Filter App
    </h1>

    <!-- Filters -->
    <div class="grid md:grid-cols-3 gap-4 mb-6">

      <!-- Search -->
      <input
        v-model="search"
        type="text"
        placeholder="Search products..."
        class="p-3 border rounded"
      />

      <!-- Category -->
      <select v-model="selectedCategory" class="p-3 border rounded">
        <option value="">All Categories</option>

        <option
          v-for="category in categories"
          :key="category"
          :value="category"
        >
          {{ category }}
        </option>
      </select>

      <!-- Sort -->
      <select v-model="sortOrder" class="p-3 border rounded">
        <option value="">Sort By Price</option>
        <option value="low">Low → High</option>
        <option value="high">High → Low</option>
      </select>

    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center text-gray-500">
      Loading products...
    </div>

    <!-- Products -->
    <div
      v-else
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"
    >

      <ProductCard
        v-for="product in filteredProducts"
        :key="product.id"
        :product="product"
      />

    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import ProductCard from '../components/ProductCard.vue'


const products = ref([])
const filteredSearch = ref('')
const search = ref('')
const selectedCategory = ref('')
const sortOrder = ref('')
const loading = ref(true)


// Debounce Search
let timeout = null

watch(search, (value) => {
  clearTimeout(timeout)

  timeout = setTimeout(() => {
    filteredSearch.value = value
  }, 500)
})


// Fetch Products
const fetchProducts = async () => {
  try {
    const res = await fetch('https://fakestoreapi.com/products')
    products.value = await res.json()
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}


// Categories
const categories = computed(() => {
  return [...new Set(products.value.map(p => p.category))]
})


// Filtered Products
const filteredProducts = computed(() => {

  let result = [...products.value]

  // Search Filter
  if (filteredSearch.value) {
    result = result.filter(product =>
      product.title
        .toLowerCase()
        .includes(filteredSearch.value.toLowerCase())
    )
  }

  // Category Filter
  if (selectedCategory.value) {
    result = result.filter(
      product => product.category === selectedCategory.value
    )
  }

  // Sort
  if (sortOrder.value === 'low') {
    result.sort((a, b) => a.price - b.price)
  }

  if (sortOrder.value === 'high') {
    result.sort((a, b) => b.price - a.price)
  }

  return result
})

onMounted(fetchProducts)
</script>