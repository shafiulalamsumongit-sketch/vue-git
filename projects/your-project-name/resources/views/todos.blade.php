<!DOCTYPE html>
<html>
<head>
    <title>Vue Dashboard Pattern</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 40px auto; }
        .done { text-decoration: line-through; color: gray; }
        button { margin: 0 4px; }
    </style>
</head>
<body>
<h2>Todo Dashboard</h2>
<div id="app">
    <!-- ADD -->
    <input v-model="newTodo" placeholder="New todo">
    <button @click="addTodo">Add</button>
    <hr>
    <!-- SEARCH -->
    <input v-model="search" placeholder="Search">
    <ul>
        <li v-for="todo in todos" :key="todo.id">
            <span :class="{ done: todo.completed }">
                @{{ todo.title }}
            </span>
            <button @click="startEdit(todo)">✏️</button>
            <button @click="remove(todo)">❌</button>
        </li>
    </ul>
    <!-- PAGINATION -->
    <button
        :disabled="page === 1"
        @click="page--"
    >Prev</button>
    Page @{{ page }}
    <button
        :disabled="page === lastPage"
        @click="page++"
    >Next</button>
    <!-- EDIT -->
    <div v-if="editing">
        <h4>Edit Todo (autosave)</h4>
        <input v-model="editTitle">
        <button @click="stopEdit">Close</button>
    </div>
</div>
<script type="module">
import {
    createApp,
    ref,
    watch,
    watchEffect
} from 'https://unpkg.com/vue@3/dist/vue.esm-browser.js'
/* ---------------- Debounce Utility ---------------- */
const debounce = (fn, delay = 500) => {
    let timer
    return (...args) => {
        clearTimeout(timer)
        timer = setTimeout(() => fn(...args), delay)
    }
}
createApp({
    setup() {
        /* ---------- STATE ---------- */
        const todos = ref([])
        const page = ref(1)
        const lastPage = ref(1)
        const search = ref('')
        const newTodo = ref('')
        const editing = ref(false)
        const editId = ref(null)
        const editTitle = ref('')
        const csrf = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content')

        /* ---------- URL SYNC (INIT) ---------- */
        const params = new URLSearchParams(window.location.search)
        page.value = Number(params.get('page')) || 1
        search.value = params.get('search') || ''
        /* ---------- API ---------- */
        const fetchTodos = async () => {
            const res = await fetch(
                `/api/todos?page=${page.value}&search=${search.value}`
            )
            const data = await res.json()

            todos.value = data.data
            lastPage.value = data.last_page
        }
        /* ---------- watchEffect (AUTO FETCH) ---------- */
        watchEffect(() => {
            fetchTodos()
        })
        /* ---------- watch (URL SYNC) ---------- */
        watch([page, search], () => {
            const url = new URL(window.location)
            url.searchParams.set('page', page.value)
            url.searchParams.set('search', search.value)
            history.replaceState({}, '', url)
        })
        /* ---------- DEBOUNCED AUTOSAVE ---------- */
        const saveEdit = debounce(async () => {
            if (!editId.value) return
            await fetch(`/api/todos/${editId.value}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    title: editTitle.value
                })
            })

            fetchTodos()
        }, 600)

        watch(editTitle, () => {
            if (editing.value && editTitle.value.length > 2) {
                saveEdit()
            }
        })
        /* ---------- METHODS ---------- */
        const addTodo = async () => {
            await fetch('/api/todos', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ title: newTodo.value })
            })
            newTodo.value = ''
            fetchTodos()
        }
        const startEdit = (todo) => {
            editing.value = true
            editId.value = todo.id
            editTitle.value = todo.title
        }
        const stopEdit = () => {
            editing.value = false
            editId.value = null
            editTitle.value = ''
        }
        const remove = async (todo) => {
            await fetch(`/api/todos/${todo.id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrf }
            })
            fetchTodos()
        }
        return {
            todos,
            page,
            lastPage,
            search,
            newTodo,
            editing,
            editTitle,
            addTodo,
            startEdit,
            stopEdit,
            remove
        }
    }
}).mount('#app')
</script>
</body>
</html>
