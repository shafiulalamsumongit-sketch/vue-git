<template>
  <div class="dashboard-view">
    <div class="stat-grid">
      <div class="stat-card" v-for="s in stats" :key="s.label" :style="{ '--accent-local': s.color }">
        <div class="stat-icon" :style="{ background: s.color + '22', color: s.color }">
          <span v-html="s.icon"></span>
        </div>
        <div class="stat-info">
          <div class="stat-value">{{ s.value }}</div>
          <div class="stat-label">{{ s.label }}</div>
        </div>
        <div class="stat-trend" :class="s.up ? 'up' : 'down'">
          {{ s.up ? '▲' : '▼' }} {{ s.change }}
        </div>
      </div>
    </div>

    <div class="dash-row">
      <div class="activity-card">
        <h3 class="card-title">Recent Activity</h3>
        <ul class="activity-list">
          <li v-for="a in activity" :key="a.id" class="activity-item">
            <div class="act-dot" :style="{ background: a.color }"></div>
            <div class="act-info">
              <span class="act-text">{{ a.text }}</span>
              <span class="act-time">{{ a.time }}</span>
            </div>
          </li>
        </ul>
      </div>

      <div class="quick-card">
        <h3 class="card-title">Quick Actions</h3>
        <div class="quick-actions">
          <router-link to="/users" class="qa-btn">
            <span>👥</span> View Users
          </router-link>
          <button class="qa-btn" @click="$router.push('/')">
            <span>🏠</span> Go Home
          </button>
          <button class="qa-btn" @click="$router.push('/about')">
            <span>ℹ️</span> About
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const stats = [
  { label: 'Total Users', value: '10', change: '5%', up: true, color: '#6c63ff', icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>' },
  { label: 'API Calls', value: '1,204', change: '12%', up: true, color: '#40c97f', icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>' },
  { label: 'Errors', value: '3', change: '2%', up: false, color: '#f38ba8', icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' },
  { label: 'Uptime', value: '99.9%', change: '0.1%', up: true, color: '#fab387', icon: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>' },
]

const activity = [
  { id: 1, text: 'Users fetched from API', time: 'Just now', color: '#6c63ff' },
  { id: 2, text: 'Router initialized', time: '1m ago', color: '#40c97f' },
  { id: 3, text: 'App mounted successfully', time: '2m ago', color: '#40c97f' },
  { id: 4, text: 'Component tree loaded', time: '2m ago', color: '#fab387' },
  { id: 5, text: 'Vite dev server started', time: '3m ago', color: '#4facfe' },
]
</script>

<style scoped>
.dashboard-view { display: flex; flex-direction: column; gap: 24px; }

.stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px;
}

.stat-card {
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 14px;
}

.stat-icon {
  width: 46px;
  height: 46px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.stat-info { flex: 1; }
.stat-value { font-size: 22px; font-weight: 800; }
.stat-label { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }

.stat-trend { font-size: 12px; font-weight: 600; }
.stat-trend.up { color: #40c97f; }
.stat-trend.down { color: #f38ba8; }

.dash-row { display: grid; grid-template-columns: 1fr 300px; gap: 16px; }

@media (max-width: 800px) {
  .dash-row { grid-template-columns: 1fr; }
}

.activity-card, .quick-card {
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 22px;
}

.card-title { font-size: 15px; font-weight: 700; margin-bottom: 16px; }

.activity-list { list-style: none; display: flex; flex-direction: column; gap: 14px; }

.activity-item { display: flex; align-items: flex-start; gap: 12px; }

.act-dot {
  width: 9px;
  height: 9px;
  border-radius: 50%;
  margin-top: 4px;
  flex-shrink: 0;
}

.act-info { display: flex; flex-direction: column; gap: 2px; }
.act-text { font-size: 13.5px; font-weight: 500; }
.act-time { font-size: 11.5px; color: var(--text-secondary); }

.quick-actions { display: flex; flex-direction: column; gap: 10px; }

.qa-btn {
  display: flex;
  align-items: center;
  gap: 10px;
  background: var(--content-bg);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 12px 14px;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--text-primary);
  transition: background 0.15s, border-color 0.15s;
  cursor: pointer;
}

.qa-btn:hover {
  background: var(--accent-light);
  border-color: var(--accent);
  color: var(--accent);
}
</style>
