<template>
  <div class="auth-page">
    <!-- Left panel -->
    <div class="auth-panel auth-panel--left">
      <div class="brand">
        <div class="brand-logo">V</div>
        <span class="brand-name">VueApp</span>
      </div>
      <div class="panel-content">
        <h1 class="panel-headline">Join<br />us today.</h1>
        <p class="panel-sub">Create your account and get started in seconds. No credit card required.</p>

        <ul class="perks">
          <li v-for="p in perks" :key="p">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#a9a3ff" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            {{ p }}
          </li>
        </ul>
      </div>
      <div class="panel-footer">Already have an account?
        <router-link to="/login" class="auth-link">Sign in →</router-link>
      </div>
    </div>

    <!-- Right panel / form -->
    <div class="auth-panel auth-panel--right">
      <div class="form-card">
        <div class="form-head">
          <h2>Create account</h2>
          <p>Fill in the details below to get started</p>
        </div>

        <form class="auth-form" @submit.prevent="handleRegister" novalidate>

          <!-- Name row -->
          <div class="field-row">
            <div class="field" :class="fieldClass('firstName')">
              <label>First name</label>
              <div class="input-wrap">
                <svg class="input-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <input type="text" v-model="form.firstName" placeholder="Jane" @blur="touch('firstName')" />
                <StatusIcon :touched="touched.firstName" :valid="!errors.firstName" />
              </div>
              <span class="error-msg" v-if="errors.firstName">{{ errors.firstName }}</span>
            </div>

            <div class="field" :class="fieldClass('lastName')">
              <label>Last name</label>
              <div class="input-wrap">
                <svg class="input-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <input type="text" v-model="form.lastName" placeholder="Doe" @blur="touch('lastName')" />
                <StatusIcon :touched="touched.lastName" :valid="!errors.lastName" />
              </div>
              <span class="error-msg" v-if="errors.lastName">{{ errors.lastName }}</span>
            </div>
          </div>

          <!-- Email -->
          <div class="field" :class="fieldClass('email')">
            <label>Email address</label>
            <div class="input-wrap">
              <svg class="input-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <input type="email" v-model="form.email" placeholder="jane@example.com" @blur="touch('email')" autocomplete="email" />
              <StatusIcon :touched="touched.email" :valid="!errors.email" />
            </div>
            <span class="error-msg" v-if="errors.email">{{ errors.email }}</span>
          </div>

          <!-- Password -->
          <div class="field" :class="fieldClass('password')">
            <label>Password</label>
            <div class="input-wrap">
              <svg class="input-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <input :type="showPass ? 'text' : 'password'" v-model="form.password" placeholder="Min. 8 characters" @blur="touch('password')" @input="touch('password')" autocomplete="new-password" />
              <button type="button" class="toggle-pass" @click="showPass = !showPass" tabindex="-1">
                <svg v-if="!showPass" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg v-else width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              </button>
            </div>
            <span class="error-msg" v-if="errors.password">{{ errors.password }}</span>
            <!-- Strength bar -->
            <div class="strength-bar" v-if="form.password">
              <div class="strength-track">
                <div class="strength-fill" :style="{ width: strength.pct + '%', background: strength.color }"></div>
              </div>
              <span class="strength-label" :style="{ color: strength.color }">{{ strength.label }}</span>
            </div>
          </div>

          <!-- Confirm password -->
          <div class="field" :class="fieldClass('confirm')">
            <label>Confirm password</label>
            <div class="input-wrap">
              <svg class="input-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <input :type="showConfirm ? 'text' : 'password'" v-model="form.confirm" placeholder="Repeat password" @blur="touch('confirm')" autocomplete="new-password" />
              <button type="button" class="toggle-pass" @click="showConfirm = !showConfirm" tabindex="-1">
                <svg v-if="!showConfirm" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg v-else width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              </button>
            </div>
            <span class="error-msg" v-if="errors.confirm">{{ errors.confirm }}</span>
          </div>

          <!-- Terms -->
          <div class="field" :class="{ 'field--error': errors.terms }">
            <label class="checkbox-label">
              <input type="checkbox" v-model="form.terms" @change="touch('terms')" />
              <span class="checkbox-custom"></span>
              I agree to the <a href="#" class="inline-link">Terms of Service</a> and <a href="#" class="inline-link">Privacy Policy</a>
            </label>
            <span class="error-msg" v-if="errors.terms">{{ errors.terms }}</span>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn-submit" :class="{ loading: submitting }" :disabled="submitting">
            <span v-if="!submitting">Create Account</span>
            <span v-else class="spinner-wrap">
              <svg class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
              Creating account…
            </span>
          </button>

          <div class="flash flash--success" v-if="successMsg">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            {{ successMsg }}
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, defineComponent, h } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

// Inline status icon sub-component
const StatusIcon = defineComponent({
  props: { touched: Boolean, valid: Boolean },
  setup(props) {
    return () => props.touched
      ? h('span', { class: 'field-status-icon' },
          props.valid
            ? h('svg', { width: 15, height: 15, viewBox: '0 0 24 24', fill: 'none', stroke: '#40c97f', 'stroke-width': '2.5' },
                h('polyline', { points: '20 6 9 17 4 12' }))
            : h('svg', { width: 15, height: 15, viewBox: '0 0 24 24', fill: 'none', stroke: '#f38ba8', 'stroke-width': '2.5' }, [
                h('line', { x1: 18, y1: 6, x2: 6, y2: 18 }),
                h('line', { x1: 6, y1: 6, x2: 18, y2: 18 })
              ])
        )
      : null
  }
})

const perks = [
  'Access to live user data via API',
  'Interactive dashboard & analytics',
  'Collapsible sidebar navigation',
  'Free forever — no credit card',
]

const form = reactive({ firstName: '', lastName: '', email: '', password: '', confirm: '', terms: false })
const errors = reactive({ firstName: '', lastName: '', email: '', password: '', confirm: '', terms: '' })
const touched = reactive({ firstName: false, lastName: false, email: false, password: false, confirm: false, terms: false })
const showPass = ref(false)
const showConfirm = ref(false)
const submitting = ref(false)
const successMsg = ref('')

function fieldClass(f) {
  if (!touched[f]) return ''
  return errors[f] ? 'field--error' : 'field--success'
}

function touch(field) {
  touched[field] = true
  validate(field)
}

function validate(field) {
  const v = form[field]
  if (field === 'firstName') errors.firstName = v.trim() ? '' : 'First name is required.'
  if (field === 'lastName') errors.lastName = v.trim() ? '' : 'Last name is required.'
  if (field === 'email') {
    if (!v) errors.email = 'Email is required.'
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) errors.email = 'Enter a valid email address.'
    else errors.email = ''
  }
  if (field === 'password') {
    if (!v) errors.password = 'Password is required.'
    else if (v.length < 8) errors.password = 'Must be at least 8 characters.'
    else errors.password = ''
  }
  if (field === 'confirm') {
    if (!v) errors.confirm = 'Please confirm your password.'
    else if (v !== form.password) errors.confirm = 'Passwords do not match.'
    else errors.confirm = ''
  }
  if (field === 'terms') errors.terms = form.terms ? '' : 'You must accept the terms.'
}

function validateAll() {
  Object.keys(touched).forEach(f => { touched[f] = true; validate(f) })
  return Object.values(errors).every(e => !e)
}

const strength = computed(() => {
  const p = form.password
  if (!p) return { pct: 0, label: '', color: '#e2e8f0' }
  let score = 0
  if (p.length >= 8) score++
  if (p.length >= 12) score++
  if (/[A-Z]/.test(p)) score++
  if (/[0-9]/.test(p)) score++
  if (/[^A-Za-z0-9]/.test(p)) score++
  const map = [
    { pct: 20, label: 'Very weak', color: '#f38ba8' },
    { pct: 40, label: 'Weak', color: '#fab387' },
    { pct: 60, label: 'Fair', color: '#f9e2af' },
    { pct: 80, label: 'Strong', color: '#a6e3a1' },
    { pct: 100, label: 'Very strong', color: '#40c97f' },
  ]
  return map[Math.min(score, 4)]
})

async function handleRegister() {
  if (!validateAll()) return
  submitting.value = true
  await new Promise(r => setTimeout(r, 1500))
  successMsg.value = `Account created for ${form.firstName}! Redirecting to login…`
  await new Promise(r => setTimeout(r, 1200))
  router.push('/login')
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
  width: 400px;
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

.brand { display: flex; align-items: center; gap: 10px; }

.brand-logo {
  width: 36px; height: 36px;
  border-radius: 10px;
  background: var(--sidebar-active);
  color: #fff;
  font-weight: 800; font-size: 16px;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Syne', sans-serif;
}

.brand-name {
  color: #fff;
  font-size: 17px; font-weight: 700;
  font-family: 'Syne', sans-serif;
}

.panel-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 20px;
}

.panel-headline {
  font-family: 'Syne', sans-serif;
  font-size: 50px; font-weight: 800;
  color: #fff;
  line-height: 1.05;
  letter-spacing: -1px;
}

.panel-sub {
  color: var(--sidebar-muted);
  font-size: 14px;
  line-height: 1.65;
  max-width: 300px;
}

.perks {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.perks li {
  display: flex;
  align-items: center;
  gap: 10px;
  color: var(--sidebar-text);
  font-size: 13.5px;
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
  overflow-y: auto;
}

.form-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 36px;
  width: 100%;
  max-width: 460px;
  box-shadow: 0 4px 32px rgba(0,0,0,0.06);
}

.form-head { margin-bottom: 24px; }

.form-head h2 {
  font-family: 'Syne', sans-serif;
  font-size: 24px; font-weight: 800;
  color: var(--text-primary);
}

.form-head p {
  font-size: 13px;
  color: var(--text-secondary);
  margin-top: 4px;
}

/* ── Form ── */
.auth-form { display: flex; flex-direction: column; gap: 16px; }

.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

.field { display: flex; flex-direction: column; gap: 5px; }

.field label {
  font-size: 12.5px;
  font-weight: 600;
  color: var(--text-primary);
}

.input-wrap { position: relative; display: flex; align-items: center; }

.input-icon {
  position: absolute; left: 12px;
  color: var(--text-secondary);
  pointer-events: none;
}

.input-wrap input {
  width: 100%;
  padding: 10px 38px 10px 36px;
  border: 1.5px solid var(--border);
  border-radius: 9px;
  font-size: 13.5px;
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

.field-status-icon { position: absolute; right: 11px; display: flex; }

.toggle-pass {
  position: absolute; right: 11px;
  background: none;
  color: var(--text-secondary);
  display: flex; align-items: center;
  transition: color 0.15s;
}
.toggle-pass:hover { color: var(--accent); }

.error-msg { font-size: 11.5px; color: #e05c7a; font-weight: 500; }

/* Strength */
.strength-bar {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 2px;
}

.strength-track {
  flex: 1;
  height: 4px;
  background: #e2e8f0;
  border-radius: 4px;
  overflow: hidden;
}

.strength-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.3s, background 0.3s;
}

.strength-label { font-size: 11.5px; font-weight: 600; white-space: nowrap; }

/* Checkbox */
.checkbox-label {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  font-size: 12.5px;
  color: var(--text-secondary);
  cursor: pointer;
  user-select: none;
  line-height: 1.5;
}

.checkbox-label input[type="checkbox"] { display: none; }

.checkbox-custom {
  width: 16px; height: 16px;
  min-width: 16px;
  border: 1.5px solid var(--border);
  border-radius: 4px;
  display: flex; align-items: center; justify-content: center;
  transition: all 0.15s;
  margin-top: 1px;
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

.inline-link {
  color: var(--accent);
  font-weight: 600;
  text-decoration: underline;
  text-underline-offset: 2px;
}

/* Submit */
.btn-submit {
  width: 100%;
  padding: 12px;
  background: var(--accent);
  color: #fff;
  border-radius: 10px;
  font-size: 14.5px;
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
  display: flex; align-items: center; justify-content: center; gap: 8px;
}

@keyframes spin { to { transform: rotate(360deg); } }
.spin { animation: spin 0.75s linear infinite; }

/* Flash */
.flash {
  display: flex; align-items: center; gap: 8px;
  padding: 11px 14px;
  border-radius: 9px;
  font-size: 13px; font-weight: 500;
}

.flash--success {
  background: #f0faf5;
  border: 1px solid #b7edce;
  color: #1f7a4a;
}

/* Responsive */
@media (max-width: 720px) {
  .auth-panel--left { display: none; }
  .auth-panel--right { padding: 24px 16px; }
  .form-card { padding: 24px 18px; }
  .field-row { grid-template-columns: 1fr; }
}
</style>
