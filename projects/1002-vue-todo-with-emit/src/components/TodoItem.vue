<script setup>
defineProps({
  todo: Object
})
defineEmits(['delete-todo', 'toggle-todo'])
</script>

<template>
  <li class="todo-item">
    <span
      :class="{ done: todo.completed }"
      @click="$emit('toggle-todo', todo.id)"
    >
      {{ todo.text }}
    </span>
    <button @click="$emit('delete-todo', todo.id)">❌</button>
  </li>
</template>

<style scoped>
.todo-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #f8f8f8;
  margin-bottom: 8px;
  padding: 10px;
  border-radius: 6px;
  transition: 0.2s;
}
.todo-item:hover {
  background: #e6f7f2;
}
.done {
  text-decoration: line-through;
  color: gray;
  cursor: pointer;
}
span {
  flex: 1;
  text-align: left;
  cursor: pointer;
}
button {
  background: transparent;
  border: none;
  cursor: pointer;
  font-size: 16px;
}
</style>

