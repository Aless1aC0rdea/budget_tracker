# Budget Tracker

Aplicație web pentru evidența veniturilor, cheltuielilor și bugetelor lunare.
Proiect de echipă la Testarea produselor software (FSEGA, UBB).

Tehnologie: PHP 8.4, Laravel 13, MySQL (XAMPP). Interfață în română și engleză.

## Pornire pe XAMPP

1. Porniți **Apache** și **MySQL** din XAMPP Control Panel.
2. În phpMyAdmin (http://localhost/phpmyadmin) creați baza de date `budget_tracker`, cu collation `utf8mb4_unicode_ci`.
3. Deschideți un terminal în `C:\xampp\htdocs\budget-tracker` și rulați:

   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

   Pașii `copy` și `key:generate` sunt necesari doar după o clonare de pe GitHub: fișierul `.env` nu se urcă pe GitHub.

   Dacă `php` nu e recunoscut, folosiți `C:\xampp\php\php.exe` în loc de `php`.

4. Deschideți http://127.0.0.1:8000 și intrați cu contul demo: **demo** / **Demo1234**.

Fișierul `.env` este deja configurat pentru MySQL din XAMPP (utilizator `root`, fără parolă).

## Date de test

- `php artisan db:seed` – recreează contul demo cu tranzacții pe ultimele 6 luni și 3 bugete (verde, galben, depășit). Datele sunt de exemplu.
- `php artisan db:seed --class=PerformanceSeeder` – contul **perf** / **Perf1234** cu 1.000 de tranzacții, pentru testul de performanță din specificații (3.11).

## Unde e codul

| Specificație | Fișiere |
| --- | --- |
| 3.1 Elemente comune | `resources/views/layouts/app.blade.php`, `public/css/app.css` |
| 3.2 Înregistrare, 3.3 Autentificare | `app/Http/Controllers/AuthController.php`, `resources/views/auth/` |
| 3.4 Panou | `app/Http/Controllers/DashboardController.php`, `resources/views/dashboard.blade.php` |
| 3.5 Tranzacții | `app/Http/Controllers/TransactionController.php`, `app/Http/Requests/TransactionRequest.php`, `resources/views/transactions/` |
| 3.6 Categorii | `app/Http/Controllers/CategoryController.php`, `app/Models/Category.php` |
| 3.7 Bugete | `app/Http/Controllers/BudgetController.php`, `app/Models/Budget.php` |
| 3.8 Rapoarte | `app/Http/Controllers/ReportController.php`, `public/js/reports.js` |
| 3.9 Help | `lang/ro/help.php`, `lang/en/help.php` |
| 3.10 Localizare | `lang/ro/`, `lang/en/`, `app/Http/Middleware/SetLocale.php`, `app/Support/Fmt.php` |
| 3.11 Securitate, sesiune 30 min | `routes/web.php`, `.env` (`SESSION_LIFETIME=30`) |
| Baza de date | `database/migrations/` |

Fiecare regulă din cod are un comentariu cu secțiunea din specificații pe care o implementează.

## Diferențe față de specificații

- **Parolele nu rămân completate** după o eroare în formular (Laravel le golește din motive de securitate). Restul câmpurilor rămân completate, conform 3.1.
- **Luna se alege din două liste** (lună și an) la Bugete și Rapoarte, pentru că Firefox nu are câmpul de tip lună, iar 3.11 cere aceeași funcționare în Chrome, Firefox și Edge.
- **Ștergerea cere confirmare pe o pagină separată** cu butoanele Da / Nu, nu într-o fereastră pop-up.
