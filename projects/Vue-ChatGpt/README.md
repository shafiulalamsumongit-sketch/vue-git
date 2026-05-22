# VueApp

A modern Vue 3 single-page application featuring:

- ⚡ **Vue 3** with Composition API (`<script setup>`)
- 🔀 **Vue Router 4** — client-side routing with page transitions
- 🎨 **Collapsible Sidebar** — left navigation with icons, badges, and user footer
- 👥 **UserListFetcher** — fetches users from JSONPlaceholder API with loading skeletons & error handling
- 📊 **Dashboard** — stat cards and activity feed
- 🏠 **Home, About** pages included

## Project Structure

```
src/
├── assets/
│   └── main.css          # Global CSS variables & resets
├── components/
│   ├── SideNav.vue       # Collapsible left sidebar with menu
│   ├── TopBar.vue        # Top header with breadcrumb
│   └── UserListFetcher.vue  # API fetcher with loading/error states
├── router/
│   └── index.js          # Vue Router config
├── views/
│   ├── HomeView.vue
│   ├── DashboardView.vue
│   ├── UsersView.vue
│   └── AboutView.vue
├── App.vue               # Root layout
└── main.js               # App entry point
```

## Getting Started

```bash
# Install dependencies
npm install

# Start dev server
npm run dev

# Build for production
npm run build
```

Open [http://localhost:5173](http://localhost:5173) in your browser.

## Features

### Sidebar Navigation
- Click the **chevron button** (top-right of sidebar) to collapse/expand
- Active route is highlighted with the accent color
- User profile shown in the footer

### User List Fetcher
- Fetches 10 users from `https://jsonplaceholder.typicode.com/users`
- Shows **animated skeleton cards** while loading
- Shows a styled **error state** with retry button on failure
- Displays user cards with avatar, email, phone, website, address, and company
- **Refresh button** to re-fetch data
