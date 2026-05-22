<template>
  <router-link :to="`/product/${product.id}`">

    <div class="border rounded-lg p-4 shadow hover:shadow-lg transition">

      <img
        :src="product.image"
        class="h-40 mx-auto object-contain mb-4"
      />

      <h2 class="font-semibold line-clamp-2">
        {{ product.title }}
      </h2>

      <p class="text-green-600 font-bold mt-2">
        ${{ product.price }}
      </p>

      <p class="text-sm text-gray-500 mt-1">
        {{ product.category }}
      </p>

    </div>

  </router-link>
</template>

<script setup>
defineProps({
  product: Object
})
</script>