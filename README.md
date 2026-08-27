# Unitwise

**Smart Property Rental & Tenant Management Platform**

Unitwise goes beyond a traditional property listing site. On top of the usual landlord/tenant flows, it adds smart property matching, tenant preference memory, an affordability checker, application health scoring, a maintenance priority engine, occupancy/vacancy analytics, and a "what-if" rental simulator — a realistic rental ecosystem built as a professional portfolio project.

> Status: **Phase 0 — Project Foundation** (scaffold only, no features implemented yet)

## Tech Stack

**Backend**
- Laravel 12+, PHP 8.3+
- Laravel Sanctum (auth)
- Laravel Eloquent, Queues, Scheduler, Policies, Events/Listeners, API Resources

**Frontend**
- React + TypeScript
- Inertia.js
- Vite
- Tailwind CSS + shadcn/ui
- Lucide React (icons)

**Database / Cloud**
- Supabase (PostgreSQL + Storage + backups)
- Laravel remains responsible for all business logic, auth, authorization, and validation — Supabase is the managed Postgres + storage layer underneath it.

## Architecture

```
GitHub → Laravel Application → Cloud Hosting
                              → Supabase PostgreSQL
                              → Supabase Storage
```

## Roles

- **Admin** — full platform oversight
- **Landlord** — manages own properties, units, tenants, leases
- **Property Manager** — manages properties assigned by a landlord
- **Tenant** — searches, applies, rents, messages, tracks rent/lease

## Project Structure

```
app/
  Http/{Controllers,Middleware,Requests,Resources}
  Models/
  Policies/
  Services/            ← Unitwise's "intelligence" engines
    RentalMatchingService.php
    AffordabilityService.php
    VacancyAnalysisService.php
    ApplicationScoringService.php
    MaintenancePriorityService.php
    RentalSimulatorService.php
  Notifications/ Jobs/ Events/ Listeners/
database/{migrations,seeders,factories}
resources/js/
  Pages/{Auth,Dashboard,Properties,Units,Applications,Viewings,Leases,Payments,Maintenance,Messages,Analytics,Settings}
  Components/{UI,Properties,Applications,Maintenance,Analytics,Shared}
  Layouts/ Hooks/ Types/ app.tsx
tests/{Unit,Feature,Browser}
```

## Development Roadmap

| Phase | Focus | Tag |
|---|---|---|
| 0 | Project foundation | v0.1.0 |
| 1 | Authentication & accounts | v0.2.0 |
| 2 | Property & unit management | v0.3.0 |
| 3 | Listings & search | v0.4.0 |
| 4 | Rental applications | v0.5.0 |
| 5 | Property viewing scheduler | v0.6.0 |
| 6 | ⭐ Unitwise Intelligence (matching, memory, affordability, health score) | v0.7.0 |
| 7 | Lease management | v0.8.0 |
| 8 | Rent tracking & automation | v0.9.0 |
| 9 | Maintenance management | v1.0.0 |
| 10 | Messaging & notifications | v1.1.0 |
| 11 | Analytics dashboard | v1.2.0 |
| 12 | ⭐ Rental what-if simulator | v1.3.0 |
| 13 | Admin dashboard | v1.4.0 |
| 14 | UI/UX polish | v1.5.0 |
| 15 | Security & optimization | v1.6.0 |
| 16 | Testing | v1.7.0 |
| 17 | Deployment | — |
| 18 | Portfolio release | v2.0.0 |

Every phase follows: **Implementation → Testing → Bug Fixing → Git Commit → Git Tag → Push → Update README.**

## Installation

```bash
# 1. Clone
git clone <YOUR_GITHUB_REPOSITORY_URL> unitwise
cd unitwise

# 2. Backend dependencies
composer install

# 3. Frontend dependencies
npm install

# 4. Environment
cp .env.example .env
php artisan key:generate

# 5. Fill in .env: Supabase Postgres credentials, SUPABASE_URL,
#    SUPABASE_ANON_KEY, SUPABASE_SERVICE_ROLE_KEY (server-side only),
#    mail credentials, Google OAuth credentials.

# 6. Migrate database
php artisan migrate

# 7. Run dev servers
php artisan serve
npm run dev
```

## Environment Setup

See `.env.example` for the full list. Never commit `.env`. Never expose `SUPABASE_SERVICE_ROLE_KEY` to the frontend — it's server-side only.

## Testing

Planned in Phase 16: Unit, Feature, Authentication, Property, Application, Lease, Payment, Maintenance, and Authorization tests (e.g. a tenant cannot approve their own application, a landlord cannot access another landlord's tenants).

## Deployment

Planned in Phase 17: GitHub → Laravel-compatible cloud hosting → Supabase PostgreSQL → Supabase Storage, with production env, HTTPS, and domain configured.

## Demo Account

_To be added once seeders are implemented (Phase 1+)._

## Future Improvements

- AI-assisted matching (beyond the initial deterministic rules)
- SMS / push / WhatsApp notifications
- Realtime messaging
- Advanced vacancy prediction

---

Built by Poli as a portfolio project.
