# Budget Tracker – teste automate (Playwright)

76 de teste pentru specificațiile aplicației Budget Tracker, cu structura de page objects:
`pages/*.po.ts` (câte o clasă pentru fiecare pagină), `tests/*.spec.ts` (câte o suită pentru fiecare secțiune din specificații), `utils/` (navigare, browser, date de test).

| Suită | Specificație | Ce verifică |
| --- | --- | --- |
| 01-autentificare | 3.1, 3.2, 3.3 | fluxul complet: redirecționare, cont nou, date greșite, login, deconectare |
| 02-inregistrare | 3.2 | clase de echivalență și valori limită: username 2/3/20/21, parolă 7/8/30/31, email, confirmare, duplicat |
| 03-tranzactii | 3.5, 3.4 | sumă 0 / 0,01 / 999999,99 / 1000000 / 3 zecimale, dată în viitor, descriere 100/101, editare, ștergere Da/Nu, filtre, perioadă invalidă, sold |
| 04-categorii | 3.6 | categorii predefinite, nume 1/2/30/31, unicitate pe nume+tip, redenumire, ștergere, categorie cu tranzacții |
| 05-bugete | 3.7 | pragurile de culoare la 79,99% / 80% / 100% / 100,01%, alerta de pe Panou, înlocuirea bugetului, suma 0,99 / 1,00 |
| 06-rapoarte | 3.8 | totaluri, tabel pe categorii cu procente, grafice, lună fără tranzacții |
| 07-localizare | 3.10 | formate RO/EN, comutator pe pagina curentă, limba păstrată la reautentificare, categorii proprii netraduse |
| 08-securitate | 3.1, 3.11 | redirecționare fără cont, acces la tranzacția altui utilizator (404), text SQL în filtru |

Fiecare suită are în comentariul de sus pașii numerotați și rezultatele așteptate, ca în exemplul de la curs.

## Rulare

1. Porniți aplicația (`php artisan serve` în `budget-tracker`).
2. În acest folder:

   ```
   npm install
   npx playwright install chromium
   npx playwright test
   npx playwright show-report
   ```

   Cu browserul vizibil: `npx playwright test --headed`.

Testele își creează singure conturi noi la fiecare rulare, deci nu depind de contul demo.
În `.env` sunt `BASE_URL` (adresa aplicației) și `PASSWORD` (parola conturilor de test).
