<template>
  <div class="max-w-4xl mx-auto p-6">
    <!-- Title -->
    <h1 class="text-3xl font-bold mb-6 text-center">Product Search Filter</h1>

    <p>
      This project demonstrates Vue 3 reactive filtering using computed
      properties, API data fetching, real-time search functionality, and
      responsive UI rendering.
    </p>

    <p>https://chatgpt.com/c/68e67cff-0b70-8324-8adb-74add378d86c</p>


    
    <!-- Search Input -->
    <input
      v-model="search"
      type="text"
      placeholder="Search products..."
      class="w-full p-3 border rounded mb-6"
    />

    <!-- Loading -->
    <div v-if="loading" class="text-center text-gray-500">
      Loading products...
    </div>

    <!-- Product Grid -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="product in filteredProducts"
        :key="product.id"
        class="border rounded-lg p-4 shadow hover:shadow-lg transition"
      >
        <!-- Product Image -->
        <img
          :src="product.image"
          :alt="product.title"
          class="h-40 mx-auto object-contain mb-4"
        />

        <!-- Product Title -->
        <h2 class="font-semibold mb-2 line-clamp-2">
          {{ product.title }}
        </h2>

        <!-- Price -->
        <p class="text-green-600 font-bold mb-2">${{ product.price }}</p>

        <!-- Category -->
        <p class="text-sm text-gray-500">
          {{ product.category }}
        </p>
      </div>
    </div>

    <!-- No Results -->
    <div
      v-if="!loading && filteredProducts.length === 0"
      class="text-center text-red-500 mt-6"
    >
      No products found
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";

// State
const products = ref([]);
const search = ref("");
const loading = ref(true);

// Fetch Products
const fetchProducts = async () => {
  try {
    const res = await fetch("https://fakestoreapi.com/products");
    products.value = await res.json();
  } catch (error) {
    console.error("Failed to fetch products", error);
  } finally {
    loading.value = false;
  }
};

// Computed Filter
const filteredProducts = computed(() => {
  return products.value.filter((product) =>
    product.title.toLowerCase().includes(search.value.toLowerCase()),
  );
});

// Load data
onMounted(fetchProducts);
</script>
