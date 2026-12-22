# BracketKu

Aplikasi web manajemen turnamen **Single Elimination** (game, esports, futsal, badminton, dll.) dengan generator bagan otomatis termasuk penanganan **`BYE`**, dibangun dengan **Laravel 13**, **MySQL 8**, **Tailwind CSS**, dan **Vanilla JavaScript** mengikuti prinsip **SOLID**.

> Proyek ini dikembangkan secara bertahap dengan commit yang terstruktur per fitur.

## Tech Stack

- **Backend:** PHP 8.3, Laravel 13
- **Database:** MySQL 8
- **Frontend:** Blade, Tailwind CSS, Vanilla JS (Fetch API), Vite
- **Testing:** PHPUnit 12
- **Architecture:** SOLID Principles (Contracts/Interfaces, Repositories, Strategies, Services, Policies, Form Requests, API Resources)

## Struktur Folder Utama (Arsitektur SOLID)

```text
app/
├── Contracts/
│   ├── Repositories/     # ISP & DIP: kontrak akses data terpisah (Read/Write/Match/Participant)
│   └── Strategies/       # OCP & LSP: kontrak generator bracket & urutan seeding
├── Enums/                # Backed Enums (TournamentFormat, TournamentStatus, SeedingMode, MatchStatus)
├── Http/
│   ├── Controllers/      # Adapter HTTP tipis
│   ├── Requests/         # SRP: validasi input
│   └── Resources/        # SRP: transformasi respons JSON API
├── Models/               # Eloquent models
├── Policies/             # SRP: otorisasi kepemilikan turnamen
├── Repositories/         # Implementasi Eloquent dari Contracts/Repositories
├── Services/             # Logika bisnis (Tournament, Participant, BracketGenerator, MatchResult)
└── Strategies/
    ├── Bracket/          # SingleEliminationStrategy (mudah diperluas ke format lain)
    └── Seeding/          # SeededOrderStrategy & RandomOrderStrategy
```

## Roadmap Tahapan

- [x] **Tahap 1:** Kerangka proyek Laravel 13, konfigurasi MySQL & struktur folder SOLID
- [x] **Tahap 2:** Migration database (`tournaments`, `participants`, `matches`)
- [x] **Tahap 3:** Eloquent Models, relasi & demo seeders
- [x] **Tahap 4:** Contracts/Interfaces, Repositories & Service Provider bindings (SOLID)
- [x] **Tahap 5:** Auth panitia & `TournamentPolicy`
- [x] **Tahap 6:** Engine `BracketGeneratorService` + strategi Single Elimination (`BYE`) & Seeding
- [x] **Tahap 7:** CRUD turnamen, manajemen peserta & input skor + promosi pemenang
- [ ] **Tahap 8:** UI responsif bagan bracket, modal skor (JS) & halaman publik `/t/{slug}`
- [ ] **Tahap 9:** Public read-only JSON API (`/api/tournaments/...`)
- [ ] **Tahap 10:** Unit & Feature tests + GitHub Actions CI + final dokumentasi

## Instalasi Lokal (Draft Awal)

```bash
composer install
cp .env.example .env
php artisan key:generate
# Buat database MySQL bernama `bracketku`, lalu pada tahap migrasi:
php artisan migrate
php artisan serve
```
