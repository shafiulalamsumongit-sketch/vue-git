<template>
  <div class="p-6 bg-white shadow rounded text-center">
    <p class="text-lg italic mb-4">"{{ quote }}"</p>
    <p class="text-sm text-gray-500">- {{ author }}</p>

    <button
      @click="$emit('new-quote')"
      class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
    >
      New Quote
    </button>
  </div>
</template>

<script setup>
defineProps({
  quote: String,
  author: String
})
</script>
