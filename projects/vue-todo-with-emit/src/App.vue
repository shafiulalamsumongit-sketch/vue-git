<script setup>
import { ref } from 'vue'
import TodoItem from './components/TodoItem.vue'

// State
const newTodo = ref('')
const todos = ref([
  { id: 1, text: 'Learn Vue 3', completed: false },
  { id: 2, text: 'Build Todo App', completed: false }
])

// Add new todo
const addTodo = () => {
  if (newTodo.value.trim() === '') return
  todos.value.push({
    id: Date.now(),
    text: newTodo.value,
    completed: false
  })
  newTodo.value = ''
}

// Delete todo
const deleteTodo = (id) => {
  todos.value = todos.value.filter(todo => todo.id !== id)
}

// Toggle completed
const toggleTodo = (id) => {
  const todo = todos.value.find(t => t.id === id)
  if (todo) todo.completed = !todo.completed
}
</script>

<template>
  <div class="app">
    <h1>Vue 3 Todo List ✅</h1>

    <div class="add-todo">
      <input
        v-model="newTodo"
        placeholder="Enter new task..."
        @keyup.enter="addTodo"
      />
      <button @click="addTodo">Add</button>
    </div>

    <ul>
      <TodoItem
        v-for="todo in todos"
        :key="todo.id"
        :todo="todo"
        @delete-todo="deleteTodo"
        @toggle-todo="toggleTodo"
      />
    </ul>
  </div>
</template>

<style scoped>
.app {
  max-width: 400px;
  margin: 60px auto;
  text-align: center;
  font-family: Arial, sans-serif;
}
.add-todo {
  margin-bottom: 20px;
}
input {
  padding: 8px;
  width: 60%;
  border-radius: 5px;
  border: 1px solid #ccc;
}
button {
  padding: 8px 12px;
  margin-left: 8px;
  background-color: #42b883;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
button:hover {
  background-color: #2c8e68;
}
ul {
  list-style: none;
  padding: 0;
}
</style>
