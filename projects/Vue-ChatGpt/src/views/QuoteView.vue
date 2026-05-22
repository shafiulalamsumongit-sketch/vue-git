<template>
  <div class="flex justify-center items-center min-h-screen bg-gray-100">
    <QuoteCard
      :quote="quote"
      :author="author"
      @new-quote="fetchQuote"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import QuoteCard from '../views/QuoteCard.vue'

const quote = ref('')
const author = ref('')

const fetchQuote = async () => {
  try {

    const randomNum = Math.floor(Math.random() * 100) + 1;
//document.getElementById("myTextView").innerText = randomNum;

    const res = await fetch('https://dummyjson.com/quotes/'+ randomNum)
    const data = await res.json()

    quote.value = data.quote
    author.value = data.author
  } catch (error) {
    quote.value = 'Failed to load quote'
    author.value = ''
  }
}

onMounted(fetchQuote)
</script>
