import { Page, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { PASSWORD, emailFor, isoDate, roDate, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";
import { Dashboard } from "../pages/dashboard.po";
import { Transactions } from "../pages/transactions.po";

const AMOUNT_ERROR = "Suma trebuie să fie între 0,01 și 999.999,99, cu cel mult 2 zecimale.";

/**
 * Pagina Tranzacții (spec 3.5).
 *
 * Suma – clase de echivalență și valori limită:
 * | Clasa                    | Valori testate          | Rezultat așteptat |
 * | sub minim                | 0                       | eroare            |
 * | limita minimă            | 0,01                    | salvată           |
 * | limita maximă            | 999999,99               | salvată           |
 * | peste maxim              | 1000000                 | eroare            |
 * | prea multe zecimale      | 12,345                  | eroare            |
 * | nenumerică               | abc                     | eroare            |
 *
 * 1. Open the add form - expect: no type selected, empty amount, date = today
 * 2. Choose 'Venit' / 'Cheltuială' - expect only the categories of that type
 * 3. Submit the empty form - expect messages for type, amount and category
 * 4. Amount limits (table above)
 * 5. Date tomorrow - expect 'Data nu poate fi în viitor.'
 * 6. Description with 101 characters - expect error; with 100 characters - expect saved
 * 7. Add income 'Salariu' 5000 - expect the row: today, Venit, Salariu, 'Salariu decembrie', '5.000,00 lei'
 * 8. Amount with comma '12,50' - expect '12,50 lei'
 * 9. Edit a transaction - expect the form filled with its values, then the new amount in the list
 * 10. Delete -> 'Nu' - expect the row is still there
 * 11. Delete -> 'Da' - expect the row is gone and 'Tranzacția a fost ștearsă.'
 * 12. Filter by type 'Venit' - expect only income rows
 * 13. Filter by text in description - expect only matching rows
 * 14. Period 'de la' after 'până la' - expect 'Perioadă invalidă' and the filter not applied
 * 15. Filter without results - expect 'Nu există tranzacții pentru filtrele alese'
 * 16. Balance on 'Panou' - expect income minus expenses
 */
test.describe.serial("TC-TRZ: Tranzacții", () => {
  let page: Page;
  let login: Login;
  let dashboard: Dashboard;
  let transactions: Transactions;
  const username = uniqueUsername("trz");

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    login = new Login(page);
    dashboard = new Dashboard(page);
    transactions = new Transactions(page);
    await new Register(page).register(username, emailFor(username), PASSWORD());
    await login.login(username, PASSWORD());
  });

  test.afterAll(async () => {
    await transactions.logoutAndClose();
  });

  test("Open the add form", async () => {
    await dashboard.clickAddTransaction();

    await transactions.assertFormDefaultState(isoDate());
  });

  test("Category list follows the chosen type", async ({}, testInfo) => {
    await transactions.selectType("Venit");
    const income = await transactions.visibleCategoryOptions();
    await transactions.selectType("Cheltuială");
    const expense = await transactions.visibleCategoryOptions();

    test.expect.soft(income).toEqual(["Alte venituri", "Bursă", "Salariu"]);
    test.expect.soft(expense).toEqual(["Altele", "Chirie", "Distracție", "Mâncare", "Sănătate", "Transport", "Utilități"]);
    testInfo.annotations.push({ type: "spec", description: "3.5 – lista conține doar categoriile tipului ales" });
  });

  test("Submit the empty form", async () => {
    await transactions.openAddForm();
    await transactions.clickSave();

    await transactions.assertNotSaved();
    await transactions.assertFieldError("type", "Alegeți tipul: Venit sau Cheltuială.");
    await transactions.assertFieldError("amount", "Introduceți suma.");
    await transactions.assertFieldError("category_id", "Alegeți categoria.");
  });

  for (const amount of ["0", "1000000", "12,345", "abc"]) {
    test(`Amount '${amount}' is rejected`, async () => {
      await transactions.openAddForm();
      await transactions.fillForm({ type: "Cheltuială", amount, category: "Mâncare", description: `invalid ${amount}` });
      await transactions.clickSave();

      await transactions.assertNotSaved();
      await transactions.assertFieldError("amount", AMOUNT_ERROR);
    });
  }

  test("Amount '0,01' (limita minimă) is saved", async () => {
    await transactions.add({ type: "Cheltuială", amount: "0,01", category: "Mâncare", description: "Limita minima" });

    await transactions.assertSaved();
    await transactions.assertRow("Limita minima", [roDate(), "Cheltuială", "Mâncare", "Limita minima", "0,01 lei"]);
  });

  test("Amount '999999,99' (limita maximă) is saved", async () => {
    await transactions.add({ type: "Venit", amount: "999999,99", category: "Alte venituri", description: "Limita maxima" });

    await transactions.assertSaved();
    await transactions.assertRow("Limita maxima", [roDate(), "Venit", "Alte venituri", "Limita maxima", "999.999,99 lei"]);
  });

  test("Date tomorrow is rejected", async () => {
    await transactions.openAddForm();
    await transactions.fillForm({ type: "Cheltuială", amount: "10", date: isoDate(1), category: "Mâncare" });
    await transactions.clickSave();

    await transactions.assertNotSaved();
    await transactions.assertFieldError("date", "Data nu poate fi în viitor.");
  });

  test("Description with 101 and 100 characters", async () => {
    await transactions.openAddForm();
    await transactions.fillForm({ type: "Cheltuială", amount: "1", category: "Altele", description: "D".repeat(101) });
    await transactions.clickSave();
    await transactions.assertFieldError("description", "Descrierea poate avea cel mult 100 de caractere.");
    // Valorile introduse rămân în formular (spec 3.1)
    await transactions.assertFormValues("1", "D".repeat(101));

    await transactions.fillForm({ type: "Cheltuială", amount: "1", category: "Altele", description: "D".repeat(100) });
    await transactions.clickSave();
    await transactions.assertSaved();
  });

  test("Add income 'Salariu' 5000", async () => {
    await transactions.add({ type: "Venit", amount: "5000", category: "Salariu", description: "Salariu decembrie" });

    await transactions.assertSaved();
    await transactions.assertRow("Salariu decembrie", [roDate(), "Venit", "Salariu", "Salariu decembrie", "5.000,00 lei"]);
  });

  test("Amount with comma '12,50'", async () => {
    await transactions.add({ type: "Cheltuială", amount: "12,50", category: "Transport", description: "Bilet autobuz" });

    await transactions.assertSaved();
    await transactions.assertRow("Bilet autobuz", [roDate(), "Cheltuială", "Transport", "Bilet autobuz", "12,50 lei"]);
  });

  test("Edit a transaction", async () => {
    await transactions.clickRowAction("Bilet autobuz", "Editează");
    await transactions.assertFormValues("12,50", "Bilet autobuz");

    await transactions.fillForm({ type: "Cheltuială", amount: "15", description: "Bilet autobuz dus-intors" });
    await transactions.clickSave();

    await transactions.assertSaved();
    await transactions.assertRow("Bilet autobuz dus-intors", [roDate(), "Cheltuială", "Transport", "Bilet autobuz dus-intors", "15,00 lei"]);
  });

  test("Delete -> 'Nu' keeps the transaction", async () => {
    await transactions.clickRowAction("Bilet autobuz dus-intors", "Șterge");
    await transactions.confirmDelete("Nu");

    await transactions.assertRow("Bilet autobuz dus-intors", [roDate(), "Cheltuială", "Transport", "Bilet autobuz dus-intors", "15,00 lei"]);
  });

  test("Delete -> 'Da' removes the transaction", async () => {
    await transactions.clickRowAction("Bilet autobuz dus-intors", "Șterge");
    await transactions.confirmDelete("Da");

    await transactions.assertSuccessMessage("Tranzacția a fost ștearsă.");
    await transactions.assertRowAbsent("Bilet autobuz dus-intors");
  });

  test("Filter by type 'Venit'", async () => {
    await transactions.filter({ type: "Venit" });

    await transactions.assertDescriptions(["Salariu decembrie", "Limita maxima"]);
  });

  test("Filter by text in description", async () => {
    await transactions.filter({ q: "Limita" });

    await transactions.assertDescriptions(["Limita maxima", "Limita minima"]);
  });

  test("Period 'de la' after 'până la'", async () => {
    await transactions.filter({ from: isoDate(0), to: isoDate(-1), type: "Venit" });

    await transactions.assertInvalidPeriod();
    // Filtrul nu se aplică: apar toate cele 4 tranzacții, inclusiv cheltuielile
    await transactions.assertRowCount(4);
  });

  test("Filter without results", async () => {
    await transactions.filter({ q: "nu exista asa ceva" });

    await transactions.assertNoResults();
  });

  test("Balance on 'Panou' is income minus expenses", async () => {
    await dashboard.open();

    // Venituri: 999.999,99 + 5.000,00; cheltuieli: 0,01 + 1,00
    await dashboard.assertBalance("1.004.998,98 lei");
    await dashboard.assertLatestTransactionsCount(4);
  });
});
