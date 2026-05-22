<script setup>
import { ref, watch } from 'vue'
import { addProduct } from '../api.js'


const product = ref({
name: '',
category: '',
price: 0,
stock: 0,
status: 'active'
})


// Auto-save draft
watch(product, (val) => {
localStorage.setItem('draft', JSON.stringify(val))
}, { deep: true })


// Stock alert
watch(() => product.value.stock, (stock) => {
if (stock < 5) alert('⚠ Low Stock')
})


async function save() {
await addProduct(product.value)
product.value = { name:'', category:'', price:0, stock:0, status:'active' }
}
</script>


<template>
<div class="bg-white p-4 rounded shadow mb-6">
<input v-model="product.name" placeholder="Name" class="border p-2 w-full mb-2" />
<input v-model="product.category" placeholder="Category" class="border p-2 w-full mb-2" />
<input v-model.number="product.price" type="number" placeholder="Price" class="border p-2 w-full mb-2" />
<input v-model.number="product.stock" type="number" placeholder="Stock" class="border p-2 w-full mb-2" />
<button @click="save" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</div>
</template>