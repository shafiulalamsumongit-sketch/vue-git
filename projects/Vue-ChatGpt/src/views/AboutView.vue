<template>
  <div class="about-view">
    <div class="about-card">
      <div class="about-header">
        <div class="about-logo">V</div>
        <div>
          <h2>VueApp</h2>
          <p class="version">v1.0.0</p>
        </div>
      </div>
      <p class="about-desc">
        A modern single-page application built with Vue 3 and Vite. Features a collapsible sidebar,
        Vue Router navigation, and a live user data fetcher with loading and error state handling.
      </p>
      <div class="tech-stack">
        <h3>Tech Stack</h3>
        <div class="tech-list">
          <div class="tech-item" v-for="t in techs" :key="t.name">
            <span class="tech-emoji">{{ t.icon }}</span>
            <div>
              <div class="tech-name">{{ t.name }}</div>
              <div class="tech-ver">{{ t.version }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const techs = [
  { icon: '💚', name: 'Vue 3', version: 'v3.x — Composition API' },
  { icon: '🔀', name: 'Vue Router', version: 'v4.x — History mode' },
  { icon: '⚡', name: 'Vite', version: 'v5.x — Lightning fast HMR' },
  { icon: '🌐', name: 'JSONPlaceholder', version: 'Free REST API for testing' },
]
</script>

<style scoped>
.about-view { max-width: 560px; }

.about-card {
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 32px;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.about-header { display: flex; align-items: center; gap: 16px; }

.about-logo {
  width: 56px;
  height: 56px;
  border-radius: 16px;
  background: linear-gradient(135deg, #6c63ff, #9c59d1);
  color: #fff;
  font-size: 26px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
}

.about-header h2 { font-size: 22px; font-weight: 800; }
.version { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }

.about-desc {
  font-size: 14px;
  color: var(--text-secondary);
  line-height: 1.65;
  border-top: 1px solid var(--border);
  padding-top: 16px;
}

.tech-stack h3 { font-size: 14px; font-weight: 700; margin-bottom: 12px; }

.tech-list { display: flex; flex-direction: column; gap: 10px; }

.tech-item {
  display: flex;
  align-items: center;
  gap: 12px;
  background: var(--content-bg);
  border-radius: 10px;
  padding: 12px 14px;
}

.tech-emoji { font-size: 22px; }
.tech-name { font-size: 14px; font-weight: 600; }
.tech-ver { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }
</style>
