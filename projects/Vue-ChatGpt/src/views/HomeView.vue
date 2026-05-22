<template>
  <div class="home-view">
    <div class="welcome-card">
      <div class="welcome-icon">🏠</div>
      <h2>Welcome to VueApp</h2>
      <p>A modern Vue 3 application with a left sidebar navigation, Vue Router, and live API data.</p>
      <div class="quick-links">
        <router-link to="/dashboard" class="ql-btn">Go to Dashboard</router-link>
        <router-link to="/users" class="ql-btn ql-btn--outline">View Users</router-link>
      </div>
    </div>

    <div class="feature-grid">
      <div class="feature-card" v-for="f in features" :key="f.title">
        <div class="feature-icon">{{ f.icon }}</div>
        <h3>{{ f.title }}</h3>
        <p>{{ f.desc }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
const features = [
  { icon: '⚡', title: 'Vue 3 Composition API', desc: 'Built with the modern setup() syntax and Composables.' },
  { icon: '🔀', title: 'Vue Router 4', desc: 'Client-side routing with transitions between pages.' },
  { icon: '🎨', title: 'Collapsible Sidebar', desc: 'Elegant left navigation that collapses to icon-only mode.' },
  { icon: '🌐', title: 'Live API Fetch', desc: 'Users are fetched from JSONPlaceholder with loading & error states.' },
]
</script>

<style scoped>
.home-view { display: flex; flex-direction: column; gap: 24px; }

.welcome-card {
  background: linear-gradient(135deg, #6c63ff 0%, #9c59d1 100%);
  border-radius: 18px;
  padding: 40px;
  color: #fff;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 12px;
}

.welcome-icon { font-size: 40px; }

.welcome-card h2 { font-size: 26px; font-weight: 800; }
.welcome-card p { font-size: 15px; opacity: 0.88; max-width: 480px; line-height: 1.6; }

.quick-links { display: flex; gap: 12px; margin-top: 8px; flex-wrap: wrap; }

.ql-btn {
  background: #fff;
  color: #6c63ff;
  font-weight: 700;
  font-size: 13px;
  padding: 10px 20px;
  border-radius: 10px;
  transition: opacity 0.15s;
}

.ql-btn--outline {
  background: transparent;
  color: #fff;
  border: 2px solid rgba(255,255,255,0.6);
}

.ql-btn:hover { opacity: 0.85; }

.feature-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 16px;
}

.feature-card {
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.feature-icon { font-size: 28px; }
.feature-card h3 { font-size: 15px; font-weight: 700; }
.feature-card p { font-size: 13px; color: var(--text-secondary); line-height: 1.5; }
</style>
