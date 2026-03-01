# Tailwind CSS & UI Setup

This project uses **Tailwind CSS** (via CDN), **Flowbite** for interactive components, and **Heroicons** (inline SVG) for a modern healthcare SaaS dashboard.

## What's Included

- **Tailwind CSS 3** – loaded from `https://cdn.tailwindcss.com`
- **Flowbite 2** – for drawer/sidebar toggle and any future modals/dropdowns (`flowbite.min.js`)
- **Custom theme** – teal primary palette in `tailwind.config` (in `partials/head_assets.php`)
- **No Bootstrap** – all Bootstrap references have been removed from views and layouts

## File Structure

```
app/views/
├── layouts/
│   ├── main.php              # Auth pages (login, register)
│   ├── patient_dashboard.php  # Patient sidebar layout
│   ├── admin_dashboard.php   # Admin sidebar layout
│   └── doctor_dashboard.php  # Doctor sidebar layout
├── partials/
│   ├── head_assets.php       # Tailwind script + config + app.css
│   ├── flash_messages.php    # Success/error alerts
│   ├── sidebar_dashboard.php # Reusable sidebar (logo, nav, logout)
│   └── topbar_dashboard.php  # Top bar with menu toggle + user + logout
├── auth/
│   ├── login.php
│   └── register.php
├── patient/
│   ├── dashboard.php
│   ├── book_appointment.php
│   ├── appointments.php
│   └── appointment_detail.php
├── admin/
│   ├── dashboard.php
│   ├── doctors/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   └── appointments/
│       └── index.php
└── doctor/
    └── dashboard.php

public/assets/css/
└── app.css   # Minimal overrides (focus, sidebar transition)
```

## Layout Components

- **head_assets.php** – Meta, title, Tailwind CDN, optional Tailwind config (teal theme), `app.css`.
- **sidebar_dashboard.php** – Sidebar nav; expects `$sidebar_links` (array of `[url, label, icon]`) and `$sidebar_home_url`. Icons: `chart`, `calendar`, `users`, `clipboard`, `user`, `logout`, `cog`, `plus`.
- **topbar_dashboard.php** – Top bar; expects `$dashboard_title`, `$dashboard_user_name`, `$sidebar_home_url`. Contains sidebar toggle (Flowbite) and logout.
- **flash_messages.php** – Renders success/error flash messages with dismiss.

## Theme (Medical Blue / Teal)

- **Primary:** Teal (`teal-600` buttons, links, accents).
- **Sidebar:** Dark slate (`bg-slate-800`), active item `bg-teal-600`.
- **Cards:** White, `rounded-xl`, `shadow`, `border border-slate-100`.
- **Tables:** `bg-slate-50` header, `hover:bg-slate-50` rows.
- **Badges:** Teal (scheduled), green (completed), slate (cancelled), amber (no_show).

## Responsive Behavior

- **Sidebar:** Fixed on desktop (`md:translate-x-0`), off-canvas on mobile (`-translate-x-full`). Toggle via Flowbite drawer (button in topbar with `data-drawer-target="sidebar"`).
- **Main content:** `md:ml-64` to account for sidebar width when visible.
- **Top bar:** `md:pl-64` so it aligns with content when sidebar is visible.
- **Forms/Tables:** `overflow-x-auto` where needed; grid/flex used for cards and filters.

## Optional: Build Step (Production)

For production you can replace the Tailwind CDN with a built CSS file:

1. Install Tailwind and Flowbite:
   ```bash
   npm init -y
   npm install -D tailwindcss postcss autoprefixer
   npx tailwindcss init
   npm install flowbite
   ```

2. In `tailwind.config.js`, set `content` to scan your PHP views and Flowbite:
   ```js
   content: ["./app/views/**/*.php", "./node_modules/flowbite/**/*.js"]
   ```

3. Build:
   ```bash
   npx tailwindcss -i ./src/input.css -o ./public/assets/css/app.css --minify
   ```

4. In layouts, remove the Tailwind `<script>` and keep only `<link href="<?= asset('css/app.css') ?>">`.

Until then, the CDN setup requires no build and is sufficient for development.

## No Backend Changes

All controllers, models, and routes are unchanged. Only view files and the shared layout/partials were updated to use Tailwind and the new components.
