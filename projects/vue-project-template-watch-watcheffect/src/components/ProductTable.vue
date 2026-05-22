<script setup>
import { ref, watch } from "vue";
import { getProducts } from "../api.js";

const products = ref([]);
const search = ref("");
const currentPage = ref(1);
const itemsPerPage = ref(10);
const totalPages = ref(1);
let timer;
async function load() {
  const result = await getProducts(search.value, currentPage.value, itemsPerPage.value);
  products.value = result.data || result;
  totalPages.value = result.totalPages || 1;
}
watch(search, () => {
  currentPage.value = 1;
  clearTimeout(timer);
  timer = setTimeout(load, 400);
});

watch(currentPage, () => {
  load();
});
load();

</script>
<template>
  <div class="bg-white p-4 rounded shadow">
    <input
      v-model="search"
      placeholder="Search"
      class="border p-2 mb-4 w-full"
    />
    <table class="w-full">
      <tr class="border-b">
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
      </tr>
      <tr v-for="p in products" :key="p.id" class="border-b">
        <td>{{ p.name }}</td>
        <td>{{ p.price }}</td>
        <td>{{ p.stock }}</td>
      </tr>
    </table>
    
    <div class="flex justify-between items-center mt-4">
      <div class="text-sm text-gray-600">
        Page {{ currentPage }} of {{ totalPages }}
      </div>
      <div class="flex gap-2">
        <button
          @click="currentPage = Math.max(1, currentPage - 1)"
          :disabled="currentPage === 1"
          class="px-3 py-1 border rounded disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Previous
        </button>
        <button
          @click="currentPage = Math.min(totalPages, currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="px-3 py-1 border rounded disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>
