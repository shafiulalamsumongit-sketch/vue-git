<template>
  <div class="max-w-4xl mx-auto p-6">

    <div v-if="loading">
      Loading product...
    </div>

    <div v-else class="grid md:grid-cols-2 gap-8">

      <img
        :src="product.image"
        class="h-80 object-contain"
      />

      <div>

        <h1 class="text-3xl font-bold mb-4">
          {{ product.title }}
        </h1>

        <p class="text-gray-600 mb-4">
          {{ product.description }}
        </p>

        <p class="text-2xl text-green-600 font-bold">
          ${{ product.price }}
        </p>

      </div>

    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const product = ref({})
const loading = ref(true)

const fetchProduct = async () => {
  try {
    const res = await fetch(
      `https://fakestoreapi.com/products/${route.params.id}`
    )

    product.value = await res.json()

  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

onMounted(fetchProduct)
</script>