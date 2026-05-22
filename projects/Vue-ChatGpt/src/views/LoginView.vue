<template>
  <div class="auth-page">
    <!-- Left panel -->
    <div class="auth-panel auth-panel--left">
      <div class="brand">
        <div class="brand-logo">V</div>
        <span class="brand-name">VueApp</span>
      </div>
      <div class="panel-content">
        <h1 class="panel-headline">Welcome<br />back.</h1>
        <p class="panel-sub">Sign in to access your dashboard, manage users, and explore the app.</p>
        <div class="feature-pills">
          <span class="pill">⚡ Vue 3</span>
          <span class="pill">🔀 Router</span>
          <span class="pill">🌐 Live API</span>
        </div>
      </div>
      <div class="panel-footer">Don't have an account?
        <router-link to="/register" class="auth-link">Create one →</router-link>
      </div>
    </div>

    <!-- Right panel / form -->
    <div class="auth-panel auth-panel--right">
      <div class="form-card">
        <div class="form-head">
          <h2>Sign in</h2>
          <p>Enter your credentials to continue</p>
        </div>

        <form class="auth-form" @submit.prevent="handleLogin" novalidate>
          <!-- Email -->
          <div class="field" :class="{ 'field--error': errors.email, 'field--success': touched.email && !errors.email }">
            <label for="email">Email address</label>
            <div class="input-wrap">
              <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
              </svg>
              <input
                id="email" type="email" v-model="form.email"
                placeholder="you@example.com"
                @blur="touchField('email')"
                autocomplete="email"
              />
              <span class="field-status-icon" v-if="touched.email">
                <svg v-if="!errors.email" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#40c97f" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <svg v-else width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#f38ba8" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              </span>
            </div>
            <span class="error-msg" v-if="errors.email">{{ errors.email }}</span>
          </div>

          <!-- Password -->
          <div class="field" :class="{ 'field--error': errors.password, 'field--success': touched.password && !errors.password }">
            <label for="password">Password</label>
            <div class="input-wrap">
              <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <input
                id="password" :type="showPass ? 'text' : 'password'" v-model="form.password"
                placeholder="••••••••"
                @blur="touchField('password')"
                autocomplete="current-password"
              />
              <button type="button" class="toggle-pass" @click="showPass = !showPass" tabindex="-1">
                <svg v-if="!showPass" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg v-else width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              </button>
            </div>
            <span class="error-msg" v-if="errors.password">{{ errors.password }}</span>
          </div>

          <div class="form-row">
            <label class="checkbox-label">
              <input type="checkbox" v-model="form.remember" />
              <span class="checkbox-custom"></span>
              Remember me
            </label>
            <a href="#" class="forgot-link">Forgot password?</a>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn-submit" :class="{ loading: submitting }" :disabled="submitting">
            <span v-if="!submitting">Sign In</span>
            <span v-else class="spinner-wrap">
              <svg class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
              Signing in…
            </span>
          </button>

          <!-- Success flash -->
          <div class="flash flash--success" v-if="successMsg">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            {{ successMsg }}
          </div>

          <!-- Global error -->
          <div class="flash flash--error" v-if="globalError">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ globalError }}
          </div>
        </form>

        <div class="divider"><span>or continue with</span></div>

        <div class="social-row">
          <button class="social-btn" type="button">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
            Google
          </button>
          <button class="social-btn" type="button">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
            GitHub
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const form = reactive({ email: '', password: '', remember: false })
const errors = reactive({ email: '', password: '' })
const touched = reactive({ email: false, password: false })
const showPass = ref(false)
const submitting = ref(false)
const successMsg = ref('')
const globalError = ref('')

function touchField(field) {
  touched[field] = true
  validate(field)
}

function validate(field) {
  if (field === 'email') {
    if (!form.email) errors.email = 'Email is required.'
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) errors.email = 'Enter a valid email address.'
    else errors.email = ''
  }
  if (field === 'password') {
    if (!form.password) errors.password = 'Password is required.'
    else if (form.password.length < 6) errors.password = 'Must be at least 6 characters.'
    else errors.password = ''
  }
}

function validateAll() {
  ;['email', 'password'].forEach(f => { touched[f] = true; validate(f) })
  return !errors.email && !errors.password
}

async function handleLogin() {
  globalError.value = ''
  successMsg.value = ''
  if (!validateAll()) return

  submitting.value = true
  await new Promise(r => setTimeout(r, 1400))

  // Demo: accept any valid-format credentials
  if (form.email && form.password.length >= 6) {
    successMsg.value = 'Login successful! Redirecting…'
    await new Promise(r => setTimeout(r, 900))
    router.push('/')
  } else {
    globalError.value = 'Invalid email or password.'
  }
  submitting.value = false
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600&display=swap');

.auth-page {
  display: flex;
  min-height: 100vh;
  width: 100%;
  font-family: 'DM Sans', sans-serif;
}

/* ── Left panel ── */
.auth-panel--left {
  width: 420px;
  flex-shrink: 0;
  background: var(--sidebar-bg);
  display: flex;
  flex-direction: column;
  padding: 36px 40px;
  position: relative;
  overflow: hidden;
}

.auth-panel--left::before {
  content: '';
  position: absolute;
  top: -80px; right: -80px;
  width: 320px; height: 320px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(108,99,255,0.25) 0%, transparent 70%);
  pointer-events: none;
}

.auth-panel--left::after {
  content: '';
  position: absolute;
  bottom: -60px; left: -60px;
  width: 260px; height: 260px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(156,89,209,0.2) 0%, transparent 70%);
  pointer-events: none;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
}

.brand-logo {
  width: 36px; height: 36px;
  border-radius: 10px;
  background: var(--sidebar-active);
  color: #fff;
  font-weight: 800;
  font-size: 16px;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Syne', sans-serif;
}

.brand-name {
  color: #fff;
  font-size: 17px;
  font-weight: 700;
  font-family: 'Syne', sans-serif;
}

.panel-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 18px;
}

.panel-headline {
  font-family: 'Syne', sans-serif;
  font-size: 52px;
  font-weight: 800;
  color: #fff;
  line-height: 1.05;
  letter-spacing: -1px;
}

.panel-sub {
  color: var(--sidebar-muted);
  font-size: 14.5px;
  line-height: 1.65;
  max-width: 300px;
}

.feature-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.pill {
  background: rgba(108,99,255,0.18);
  color: #a9a3ff;
  border: 1px solid rgba(108,99,255,0.3);
  border-radius: 20px;
  padding: 5px 13px;
  font-size: 12.5px;
  font-weight: 600;
}

.panel-footer {
  font-size: 13px;
  color: var(--sidebar-muted);
}

.auth-link {
  color: #a9a3ff;
  font-weight: 600;
  margin-left: 4px;
  transition: color 0.15s;
}

.auth-link:hover { color: #fff; }

/* ── Right panel ── */
.auth-panel--right {
  flex: 1;
  background: var(--content-bg);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 24px;
}

.form-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 40px 36px;
  width: 100%;
  max-width: 420px;
  box-shadow: 0 4px 32px rgba(0,0,0,0.06);
}

.form-head {
  margin-bottom: 28px;
}

.form-head h2 {
  font-family: 'Syne', sans-serif;
  font-size: 26px;
  font-weight: 800;
  color: var(--text-primary);
}

.form-head p {
  font-size: 13.5px;
  color: var(--text-secondary);
  margin-top: 4px;
}

/* ── Fields ── */
.auth-form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.field label {
  font-size: 13px;
  font-weight: 600;
  color: var(--text-primary);
}

.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon {
  position: absolute;
  left: 13px;
  color: var(--text-secondary);
  pointer-events: none;
}

.input-wrap input {
  width: 100%;
  padding: 11px 40px 11px 38px;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  font-size: 14px;
  font-family: 'DM Sans', sans-serif;
  color: var(--text-primary);
  background: #fafafa;
  outline: none;
  transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
}

.input-wrap input:focus {
  border-color: var(--accent);
  background: #fff;
  box-shadow: 0 0 0 3px rgba(108,99,255,0.1);
}

.field--error .input-wrap input {
  border-color: #f38ba8;
  box-shadow: 0 0 0 3px rgba(243,139,168,0.12);
}

.field--success .input-wrap input {
  border-color: #40c97f;
  box-shadow: 0 0 0 3px rgba(64,201,127,0.1);
}

.field-status-icon {
  position: absolute;
  right: 12px;
}

.toggle-pass {
  position: absolute;
  right: 12px;
  background: none;
  color: var(--text-secondary);
  display: flex;
  align-items: center;
  transition: color 0.15s;
}

.toggle-pass:hover { color: var(--accent); }

.error-msg {
  font-size: 12px;
  color: #e05c7a;
  font-weight: 500;
}

/* ── Extras ── */
.form-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--text-secondary);
  cursor: pointer;
  user-select: none;
}

.checkbox-label input[type="checkbox"] { display: none; }

.checkbox-custom {
  width: 16px; height: 16px;
  border: 1.5px solid var(--border);
  border-radius: 4px;
  display: flex; align-items: center; justify-content: center;
  transition: all 0.15s;
  flex-shrink: 0;
}

.checkbox-label input:checked + .checkbox-custom {
  background: var(--accent);
  border-color: var(--accent);
}

.checkbox-label input:checked + .checkbox-custom::after {
  content: '✓';
  font-size: 10px;
  color: #fff;
  font-weight: 700;
}

.forgot-link {
  font-size: 13px;
  color: var(--accent);
  font-weight: 600;
  transition: opacity 0.15s;
}

.forgot-link:hover { opacity: 0.75; }

/* ── Submit ── */
.btn-submit {
  width: 100%;
  padding: 13px;
  background: var(--accent);
  color: #fff;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 700;
  font-family: 'DM Sans', sans-serif;
  transition: background 0.15s, transform 0.1s, opacity 0.15s;
  margin-top: 4px;
}

.btn-submit:not(:disabled):hover {
  background: #5a52e0;
  transform: translateY(-1px);
}

.btn-submit:disabled { opacity: 0.65; cursor: not-allowed; }

.spinner-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

@keyframes spin { to { transform: rotate(360deg); } }
.spin { animation: spin 0.75s linear infinite; }

/* ── Flashes ── */
.flash {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 11px 14px;
  border-radius: 9px;
  font-size: 13px;
  font-weight: 500;
}

.flash--success {
  background: #f0faf5;
  border: 1px solid #b7edce;
  color: #1f7a4a;
}

.flash--error {
  background: #fff5f7;
  border: 1px solid #fecdd5;
  color: #c0354f;
}

/* ── Divider ── */
.divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 20px 0 16px;
  color: var(--text-secondary);
  font-size: 12px;
}

.divider::before,
.divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
}

/* ── Social ── */
.social-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
}

.social-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--text-primary);
  background: #fff;
  transition: border-color 0.15s, background 0.15s;
}

.social-btn:hover {
  background: var(--content-bg);
  border-color: #b0b8cc;
}

/* ── Responsive ── */
@media (max-width: 720px) {
  .auth-panel--left { display: none; }
  .auth-panel--right { padding: 24px 16px; }
  .form-card { padding: 28px 20px; }
}
</style>
