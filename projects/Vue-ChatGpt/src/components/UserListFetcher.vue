<template>
  <div class="user-list-fetcher">
    <!-- Header -->
    <div class="ulf-header">
      <div>
        <h2 class="ulf-title">User List</h2>
        <p class="ulf-subtitle">Fetched from JSONPlaceholder API</p>
      </div>
      <button class="btn-refresh" @click="fetchUsers" :disabled="loading">
        <svg
          width="15" height="15" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2.5"
          :class="{ spinning: loading }"
        >
          <polyline points="23 4 23 10 17 10"/>
          <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
        </svg>
        {{ loading ? 'Loading…' : 'Refresh' }}
      </button>
    </div>

    <!-- Loading skeleton -->
    <div v-if="loading" class="skeleton-list">
      <div v-for="n in 6" :key="n" class="skeleton-card">
        <div class="skeleton-avatar"></div>
        <div class="skeleton-lines">
          <div class="skeleton-line wide"></div>
          <div class="skeleton-line narrow"></div>
          <div class="skeleton-line medium"></div>
        </div>
      </div>
    </div>

    <!-- Error state -->
    <div v-else-if="error" class="error-state">
      <div class="error-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
      </div>
      <h3>Something went wrong</h3>
      <p>{{ error }}</p>
      <button class="btn-retry" @click="fetchUsers">Try Again</button>
    </div>

    <!-- Empty state -->
    <div v-else-if="users.length === 0" class="empty-state">
      <p>No users found.</p>
    </div>

    <!-- User grid -->
    <div v-else class="user-grid">
      <div v-for="user in users" :key="user.id" class="user-card">
        <div class="user-card-header">
          <div class="user-avatar" :style="{ background: avatarColor(user.id) }">
            {{ initials(user.name) }}
          </div>
          <div class="user-meta">
            <div class="user-name">{{ user.name }}</div>
            <div class="user-username">@{{ user.username }}</div>
          </div>
          <span class="user-id">#{{ user.id }}</span>
        </div>
        <div class="user-card-body">
          <div class="info-row">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span>{{ user.email }}</span>
          </div>
          <div class="info-row">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 1.62 4.34 2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.18 6.18l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>{{ user.phone }}</span>
          </div>
          <div class="info-row">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            <span>{{ user.website }}</span>
          </div>
          <div class="info-row">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>{{ user.address.city }}, {{ user.address.street }}</span>
          </div>
        </div>
        <div class="user-card-footer">
          <span class="company-tag">{{ user.company.name }}</span>
        </div>
      </div>
    </div>

    <!-- Stats bar -->
    <div v-if="!loading && !error && users.length" class="stats-bar">
      <span>Total Users: <strong>{{ users.length }}</strong></span>
      <span>Last fetched: <strong>{{ lastFetched }}</strong></span>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const users = ref([])
const loading = ref(false)
const error = ref(null)
const lastFetched = ref('')

const COLORS = [
  'linear-gradient(135deg,#6c63ff,#9c59d1)',
  'linear-gradient(135deg,#f093fb,#f5576c)',
  'linear-gradient(135deg,#4facfe,#00f2fe)',
  'linear-gradient(135deg,#43e97b,#38f9d7)',
  'linear-gradient(135deg,#fa8231,#f7b731)',
  'linear-gradient(135deg,#fd746c,#ff9068)',
  'linear-gradient(135deg,#a18cd1,#fbc2eb)',
  'linear-gradient(135deg,#ffecd2,#fcb69f)',
  'linear-gradient(135deg,#84fab0,#8fd3f4)',
  'linear-gradient(135deg,#d4fc79,#96e6a1)',
]

function avatarColor(id) {
  return COLORS[(id - 1) % COLORS.length]
}

function initials(name) {
  return name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase()
}

async function fetchUsers() {
  loading.value = true
  error.value = null
  users.value = []

  try {
    const res = await fetch('https://jsonplaceholder.typicode.com/users')
    if (!res.ok) throw new Error(`HTTP error ${res.status}`)
    users.value = await res.json()
    lastFetched.value = new Date().toLocaleTimeString()
  } catch (err) {
    error.value = err.message || 'Failed to fetch users. Check your connection.'
  } finally {
    loading.value = false
  }
}

onMounted(fetchUsers)
</script>

<style scoped>
.user-list-fetcher {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* Header */
.ulf-header {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
}

.ulf-title {
  font-size: 22px;
  font-weight: 700;
}

.ulf-subtitle {
  font-size: 13px;
  color: var(--text-secondary);
  margin-top: 2px;
}

.btn-refresh {
  display: flex;
  align-items: center;
  gap: 7px;
  background: var(--accent);
  color: #fff;
  border-radius: 10px;
  padding: 9px 18px;
  font-size: 13px;
  font-weight: 600;
  transition: background 0.15s, opacity 0.15s;
}

.btn-refresh:disabled {
  opacity: 0.65;
  cursor: not-allowed;
}

.btn-refresh:not(:disabled):hover {
  background: #5a52e0;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.spinning {
  animation: spin 0.8s linear infinite;
}

/* Skeleton */
.skeleton-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 16px;
}

.skeleton-card {
  background: var(--card-bg);
  border-radius: 14px;
  padding: 20px;
  display: flex;
  gap: 14px;
  align-items: flex-start;
  border: 1px solid var(--border);
}

.skeleton-avatar {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: #e2e8f0;
  flex-shrink: 0;
  animation: shimmer 1.4s infinite;
}

.skeleton-lines {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.skeleton-line {
  height: 10px;
  border-radius: 6px;
  background: #e2e8f0;
  animation: shimmer 1.4s infinite;
}

.skeleton-line.wide { width: 80%; }
.skeleton-line.narrow { width: 50%; }
.skeleton-line.medium { width: 65%; }

@keyframes shimmer {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.4; }
}

/* Error */
.error-state {
  background: #fff5f5;
  border: 1px solid #fed7d7;
  border-radius: 14px;
  padding: 48px 24px;
  text-align: center;
  color: #c53030;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
}

.error-icon {
  color: var(--error);
  margin-bottom: 4px;
}

.error-state h3 {
  font-size: 17px;
  font-weight: 700;
}

.error-state p {
  font-size: 13px;
  opacity: 0.8;
}

.btn-retry {
  margin-top: 6px;
  background: var(--error);
  color: #fff;
  border-radius: 8px;
  padding: 8px 20px;
  font-size: 13px;
  font-weight: 600;
  transition: opacity 0.15s;
}

.btn-retry:hover { opacity: 0.85; }

/* Empty */
.empty-state {
  text-align: center;
  padding: 60px;
  color: var(--text-secondary);
}

/* User grid */
.user-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
  gap: 16px;
}

.user-card {
  background: var(--card-bg);
  border-radius: 14px;
  border: 1px solid var(--border);
  overflow: hidden;
  transition: box-shadow 0.2s, transform 0.2s;
}

.user-card:hover {
  box-shadow: 0 8px 24px rgba(108,99,255,0.12);
  transform: translateY(-2px);
}

.user-card-header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px 16px 12px;
}

.user-avatar {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  font-weight: 700;
  flex-shrink: 0;
}

.user-meta { flex: 1; min-width: 0; }

.user-name {
  font-size: 14px;
  font-weight: 700;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.user-username {
  font-size: 12px;
  color: var(--text-secondary);
}

.user-id {
  font-size: 11px;
  color: var(--text-secondary);
  background: var(--accent-light);
  color: var(--accent);
  padding: 2px 7px;
  border-radius: 20px;
  font-weight: 600;
  flex-shrink: 0;
}

.user-card-body {
  padding: 0 16px 12px;
  display: flex;
  flex-direction: column;
  gap: 7px;
  border-top: 1px solid var(--border);
  padding-top: 12px;
}

.info-row {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12.5px;
  color: var(--text-secondary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.info-row svg { flex-shrink: 0; color: var(--accent); }
.info-row span { overflow: hidden; text-overflow: ellipsis; }

.user-card-footer {
  padding: 10px 16px;
  background: #f8f9ff;
  border-top: 1px solid var(--border);
}

.company-tag {
  font-size: 11.5px;
  font-weight: 600;
  color: var(--accent);
  background: var(--accent-light);
  padding: 3px 10px;
  border-radius: 20px;
  display: inline-block;
}

/* Stats bar */
.stats-bar {
  display: flex;
  gap: 24px;
  font-size: 13px;
  color: var(--text-secondary);
  padding: 12px 0;
  border-top: 1px solid var(--border);
}

.stats-bar strong {
  color: var(--text-primary);
}
</style>
