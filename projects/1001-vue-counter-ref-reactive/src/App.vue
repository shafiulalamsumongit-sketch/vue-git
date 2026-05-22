<script setup>
import { ref, computed } from 'vue'

// reactive state
const count = ref(0)

// methods
const increment = () => count.value++
const decrement = () => {
  if (count.value > 0) count.value--
}
const reset = () => count.value = 0
const double = () => count.value *= 2

// computed for dynamic color
const color = computed(() => {
  if (count.value > 0) return 'green'
  if (count.value < 0) return 'red'
  return 'black'
})
</script>

<template>
  <div class="counter">
    <h1>Vue 3 Counter</h1>
    <div class="display" :style="{ color: color }">{{ count }}</div>

    <div class="buttons">
      <button @click="decrement" :disabled="count === 0">−</button>
      <button @click="reset">Reset</button>
      <button @click="increment">+</button>
      <button @click="double">Double</button>
    </div>
  </div>
</template>

<style scoped>
.counter {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 60px;
  font-family: system-ui, Arial, sans-serif;
}
h1 {
  color: #42b883;
  margin-bottom: 20px;
}
.display {
  font-size: 3rem;
  font-weight: bold;
  margin-bottom: 20px;
  transition: color 0.3s ease;
}
.buttons {
  display: flex;
  gap: 10px;
}
button {
  background: #42b883;
  color: white;
  border: none;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
}
button:hover:not(:disabled) {
  opacity: 0.9;
}
button:disabled {
  background: #ccc;
  cursor: not-allowed;
}
</style>
