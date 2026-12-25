<div align="center">

<img src="docs/banner.svg" alt="Idea: capture it, plan it, finish it" width="100%">

### Capture your thoughts. Make a plan. Finish what you start.

A calm, obsidian-and-gold **personal idea studio** built with Laravel, Tailwind CSS, and Alpine.js.  
Collect sparks, attach reference links and cover images, break big thoughts into actionable steps, and move every idea from **Pending** to **Finished**.

<p>
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=black" alt="Alpine.js 3">
  <img src="https://img.shields.io/badge/Vite-8.x-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 8">
  <img src="https://img.shields.io/badge/Pest-5.x-7A5AF8?style=for-the-badge&logo=pestphp&logoColor=white" alt="Pest 5">
</p>

[Features](#-features) • [Workflow](#-how-it-works) • [Tech Stack](#-tech-stack) • [Getting Started](#-getting-started) • [Routes](#-route-overview) • [Project Structure](#-project-structure) • [Testing](#-testing--code-quality)

</div>

---

## ✨ Features

| Feature | What it gives you |
| :--- | :--- |
| **Editorial Ideas Workspace** | A dark obsidian & warm amber-gold UI with sticky glassmorphic navigation, ambient status glows, responsive mobile drawer, and smooth reduced-motion-safe animations. |
| **Status Tracking & Progress Rail** | Every idea moves through three clear stages — `Pending`, `In progress`, and `Finished` — visualized with animated segmented progress rails across cards, detail pages, and editors. |
| **Actionable Steps Checklist** | Add, edit, reorder (up/down), and remove steps inside a transactional editor. Toggle step completion right from the idea page with a live progress bar and percentage badge. |
| **Safe Reference Links** | Attach up to 10 reference URLs per idea. Empty entries are stripped automatically, only `http://` and `https://` schemes are allowed, and domain chips are rendered cleanly. |
| **Cover Images** | Drag-and-drop image upload (JPG, PNG, WebP up to 5 MB) with live client-side preview, easy replacement, removal toggle, and automatic disk cleanup when replaced or deleted. |
| **Instant Search & Filtering** | Filter ideas server-side by status (`All`, `Pending`, `In progress`, `Finished`) and search instantaneously client-side by title or description with Alpine.js. |
| **Authentication & Profile** | Full registration, login, logout, and profile settings flow with avatar initials badge, optional password change, session regeneration, and dark glassmorphic toast notifications. |
| **Strict Ownership & Hardening** | Policy-based authorization (`IdeaPolicy`) guards every idea view, edit, delete, **and** step toggle so users can only ever access their own workspace. |

---

## 🧭 How It Works

<img src="docs/lifecycle.svg" alt="Pending, then In progress, then Finished" width="100%">

### Idea Lifecycle

```mermaid
flowchart LR
    A["💡 Capture Idea<br/>Title, notes, links & cover"] --> B["🟡 Pending<br/>Queued for later"]
    B --> C["🔵 In Progress<br/>Check off steps"]
    C --> D["🟢 Finished<br/>100% complete"]
```

### Request & Authorization Flow

```mermaid
sequenceDiagram
    actor User
    participant Route as Laravel Router
    participant Auth as Auth Middleware
    participant Policy as IdeaPolicy
    participant DB as SQLite / DB & Storage

    User->>Route: Request (/ideas, /steps/{step}, etc.)
    Route->>Auth: Verify authenticated session
    Auth-->>User: Redirect to /login if guest
    Auth->>Policy: Authorize 'workwith' ownership
    Policy-->>User: 403 Forbidden if not owner
    Policy->>DB: Validate, run DB transaction, manage files
    DB-->>User: Render Blade view + flash toast
```

---

## 🛠 Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP `8.3+`, Laravel `13.x`, Eloquent ORM (`shouldBeStrict()` + automatic eager loading) |
| **Frontend** | Blade Components, Tailwind CSS `4.x` (`@tailwindcss/vite`), Alpine.js `3.x`, Instrument Sans |
| **Build Tool** | Vite `8.x` with `laravel-vite-plugin` |
| **Database** | SQLite (default, easily swappable to MySQL / PostgreSQL) |
| **Testing & QA** | Pest `5.x`, PHPUnit `13.x`, Laravel Pint, PHPStan, Rector |

---

## 🚀 Getting Started

### Prerequisites

- **PHP** `8.3+` with standard Laravel extensions
- **Composer** `2.x`
- **Node.js** & **npm**

### Quick Setup

Clone the repository and run the built-in setup script:

```bash
git clone <your-repo-url>
cd Idea
composer run setup
```

`composer run setup` automatically installs PHP dependencies, creates `.env`, generates the app key, runs database migrations, installs npm packages, and builds production assets.

### Storage Link (for Cover Images)

Link the `public` storage disk so uploaded cover images are served correctly:

```bash
php artisan storage:link
```

### Running Locally

Start the development environment (or run Laravel and Vite separately):

```bash
# Option 1: Laravel dev script
composer run dev

# Option 2: Separate terminals
php artisan serve
npm run dev
```

When you are done developing with Vite, build fresh production assets (and make sure `public/hot` is not left behind):

```bash
npm run build
```

Then visit **http://127.0.0.1:8000** in your browser.

---

## 🗺 Route Overview

| Method | URI | Name | Middleware | Action |
| :--- | :--- | :--- | :--- | :--- |
| `ANY` | `/` | — | — | Redirects to `/ideas` |
| `GET` | `/login` | `login` | `guest` | Show login form |
| `POST` | `/login` | — | `guest` | Authenticate user |
| `GET` | `/register` | `register` | `guest` | Show registration form |
| `POST` | `/register` | — | `guest` | Create user account |
| `POST` | `/logout` | — | `auth` | Sign out & invalidate session |
| `GET` | `/profile` | `profile.edit` | `auth` | Edit profile settings |
| `PATCH` | `/profile` | `profile.update` | `auth` | Update name, email, or password |
| `GET` | `/ideas` | `idea.index` | `auth` | List & filter ideas (`?status=`) |
| `GET` | `/ideas/create` | `idea.create` | `auth` | New idea composer |
| `POST` | `/ideas` | `idea.store` | `auth` | Save new idea, steps & cover |
| `GET` | `/ideas/{idea}` | `idea.show` | `auth` | View idea, progress & steps |
| `GET` | `/ideas/{idea}/edit` | `idea.edit` | `auth` | Edit idea, reorder steps & media |
| `PATCH` | `/ideas/{idea}` | `idea.update` | `auth` | Update idea transactionally |
| `DELETE` | `/ideas/{idea}` | `idea.destroy` | `auth` | Delete idea & clean up image |
| `PATCH` | `/steps/{step}` | `step.update` | `auth` | Toggle step completion |

---

## 📁 Project Structure

```text
Idea/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── IdeaController.php         # CRUD, filtering, uploads, step syncing
│   │   │   ├── StepController.php         # Authorized step completion toggle
│   │   │   ├── ProfileController.php      # User profile management
│   │   │   ├── RegisterUserController.php # Account registration
│   │   │   └── SessionsController.php     # Login & logout
│   │   └── Requests/
│   │       ├── StoreIdeaRequest.php       # Creation validation rules
│   │       └── UpdateIdeaRequest.php      # Update validation rules
│   ├── Models/
│   │   ├── Idea.php                       # Casts (status enum, links array) & relations
│   │   ├── Step.php                       # Boolean finished cast & parent idea
│   │   └── User.php                       # User auth model & ideas relation
│   ├── Policies/
│   │   └── IdeaPolicy.php                 # Ownership guard ('workwith')
│   ├── Providers/
│   │   └── AppServiceProvider.php         # Strict models & eager loading
│   └── IdeaStatus.php                     # Backed enum: pending, in_progress, finished
├── database/
│   ├── factories/                         # IdeaFactory, StepFactory, UserFactory
│   ├── migrations/                        # Users, cache, jobs, ideas, steps tables
│   └── seeders/                           # DatabaseSeeder
├── public/
│   └── Images/                            # Brand logos
├── resources/
│   ├── css/
│   │   ├── app.css                        # Theme tokens, studio glow & animations
│   │   └── components/
│   │       ├── btn.css                    # Pill button variants
│   │       └── form.css                   # Inputs, textareas & file inputs
│   ├── js/
│   │   └── app.js                         # Alpine.js bootstrap
│   └── views/
│       ├── auth/                          # login, register
│       ├── components/                    # layout, nav, flash, card, back, form
│       ├── idea/                          # index, show, create, edit
│       ├── profile/                       # edit
│       └── welcome.blade.php              # Studio landing page
├── routes/
│   └── web.php                            # RESTful web routes
└── tests/
    ├── Feature/                           # IdeaIndexTest, IdeaStoreTest, ExampleTest
    └── Unit/                              # IdeaTest, ExampleTest
```

---

## 🔒 Security & Reliability Highlights

- **Authorization Everywhere** — Both `IdeaController` and `StepController` verify ownership through `IdeaPolicy::workwith`.
- **Safe File Uploads** — Checks for disk write failures before persisting records, deletes old images only *after* replacement succeeds, and cleans up files on delete.
- **Transactional Step Sync** — Updating an idea runs inside `DB::transaction()`, preserving existing step IDs and timestamps while creating new rows and pruning removed ones.
- **Strict Input Validation** — Uses `Rule::enum(IdeaStatus::class)`, restricts links to `http`/`https`, caps link/step counts, and filters empty link entries before saving.
- **Session Hygiene** — Regenerates session IDs on both login and registration, invalidates sessions on logout, and never flashes passwords back to the session on failed login.
- **Mass-Assignment Protection** — Explicit `$fillable` / `#[Fillable]` attributes are enforced across all models alongside `Model::shouldBeStrict()`.

---

## 🧪 Testing & Code Quality

```bash
# Run the Pest test suite
php artisan test

# Format code with Laravel Pint
./vendor/bin/pint

# Static analysis with PHPStan
./vendor/bin/phpstan analyse

# Automated refactoring check with Rector
./vendor/bin/rector process --dry-run
```

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

<div align="center">
  <br>
  <sub>Built with focus, clarity, and a touch of amber gold.</sub>
</div>
