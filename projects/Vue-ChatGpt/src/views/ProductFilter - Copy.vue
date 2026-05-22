<template>
  <div class="p-6 max-w-md mx-auto">

    <!-- Search Input -->
    <input
      v-model="search"
      type="text"
      placeholder="Search products..."
      class="w-full p-2 border rounded mb-4"
    />

    <!-- Product List -->
    <ul>
      <li
        v-for="product in filteredProducts"
        :key="product.id"
        class="p-2 border-b"
      >
        {{ product.name }} - ${{ product.price }}
      </li>
    </ul>

    <!-- No Result -->
    <p v-if="filteredProducts.length === 0" class="text-red-500 mt-2">
      No products found
    </p>

  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

// Search input
const search = ref('')

// Product list
const products = ref([
  { id: 1, name: 'iPhone 15', price: 999 },
  { id: 2, name: 'Samsung Galaxy S24', price: 899 },
  { id: 3, name: 'MacBook Pro', price: 1999 },
  { id: 4, name: 'Dell Laptop', price: 1200 },
  { id: 5, name: 'AirPods Pro', price: 249 },
])

// Computed filter
const filteredProducts = computed(() => {
console.log('filteredProducts');
  return products.value.filter(product =>
    product.name.toLowerCase().includes(search.value.toLowerCase())
  )
})
</script>