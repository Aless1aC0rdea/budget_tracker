import { Page, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { PASSWORD, emailFor, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";
import { Dashboard } from "../pages/dashboard.po";
import { Transactions } from "../pages/transactions.po";
import { Budgets } from "../pages/budgets.po";

/**
 * Pagina Bugete (spec 3.7) – valorile limită ale pragurilor de culoare, pentru un buget de 100,00 lei:
 *
 * | Cheltuit  | Procent  | Culoare | Mesaj                              |
 * | 0,00      | 0,00%    | verde   | –                                  |
 * | 79,99     | 79,99%   | verde   | –                                  |
 * | 80,00     | 80,00%   | galben  | Aproape de limita bugetului        |
 * | 100,00    | 100,00%  | galben  | Aproape de limita bugetului        |
 * | 100,01    | 100,01%  | roșu    | Buget depășit cu 0,01 lei          |
 *
 * 1. Set a budget of 100,00 lei for 'Mâncare' - expect 'Bugetul a fost salvat.' and 0,00% green
 * 2-5. Add expenses in 'Mâncare' to reach each row of the table - expect the color, percent and message
 * 6. 'Panou' - expect the alert 'Mâncare: Buget depășit cu 0,01 lei'
 * 7. Save 'Mâncare' again with 200,00 lei - expect it replaces the first (one card, 50,01%, green)
 *    and no alert on 'Panou'
 * 8. Budget amount 0,99 - expect 'Suma bugetului trebuie să fie între 1,00 și 999.999,99, cu cel mult 2 zecimale.'
 * 9. Budget amount 1,00 (limita minimă) - expect saved
 */
test.describe.serial("TC-BUG: Bugete – praguri de culoare", () => {
  let page: Page;
  let dashboard: Dashboard;
  let transactions: Transactions;
  let budgets: Budgets;
  const username = uniqueUsername("bug");

  const spend = async (amount: string, description: string): Promise<void> => {
    await transactions.add({ type: "Cheltuială", amount, category: "Mâncare", description });
    await budgets.open();
  };

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    dashboard = new Dashboard(page);
    transactions = new Transactions(page);
    budgets = new Budgets(page);
    await new Register(page).register(username, emailFor(username), PASSWORD());
    await new Login(page).login(username, PASSWORD());
  });

  test.afterAll(async () => {
    await budgets.logoutAndClose();
  });

  test("Set a budget of 100,00 lei for 'Mâncare'", async () => {
    await budgets.setBudget("Mâncare", "100");

    await budgets.assertSuccessMessage("Bugetul a fost salvat.");
    await budgets.assertBudget("Mâncare", { limit: "100,00 lei", spent: "0,00 lei", remaining: "100,00 lei", level: "green", percent: "0,00%" });
  });

  test("79,99 lei spent -> green", async () => {
    await spend("79,99", "Cumparaturi 1");

    await budgets.assertBudget("Mâncare", { limit: "100,00 lei", spent: "79,99 lei", remaining: "20,01 lei", level: "green", percent: "79,99%" });
  });

  test("80,00 lei spent -> yellow", async () => {
    await spend("0,01", "Cumparaturi 2");

    await budgets.assertBudget("Mâncare", { limit: "100,00 lei", spent: "80,00 lei", remaining: "20,00 lei", level: "yellow", percent: "80,00%", message: "Aproape de limita bugetului" });
  });

  test("100,00 lei spent -> yellow", async () => {
    await spend("20", "Cumparaturi 3");

    await budgets.assertBudget("Mâncare", { limit: "100,00 lei", spent: "100,00 lei", remaining: "0,00 lei", level: "yellow", percent: "100,00%", message: "Aproape de limita bugetului" });
  });

  test("100,01 lei spent -> red", async () => {
    await spend("0,01", "Cumparaturi 4");

    await budgets.assertBudget("Mâncare", { limit: "100,00 lei", spent: "100,01 lei", remaining: "-0,01 lei", level: "red", percent: "100,01%", message: "Buget depășit cu 0,01 lei" });
  });

  test("'Panou' shows the exceeded budget", async () => {
    await dashboard.open();

    await dashboard.assertBudgetAlert("Mâncare: Buget depășit cu 0,01 lei");
  });

  test("Saving 'Mâncare' again replaces the budget", async () => {
    await budgets.setBudget("Mâncare", "200");

    await budgets.assertBudgetCount(1);
    await budgets.assertBudget("Mâncare", { limit: "200,00 lei", spent: "100,01 lei", remaining: "99,99 lei", level: "green", percent: "50,01%" });
    await dashboard.open();
    await dashboard.assertNoBudgetAlerts();
  });

  test("Budget amount 0,99 is rejected", async () => {
    await budgets.setBudget("Transport", "0,99");

    await budgets.assertFieldError("amount", "Suma bugetului trebuie să fie între 1,00 și 999.999,99, cu cel mult 2 zecimale.");
  });

  test("Budget amount 1,00 (limita minimă) is saved", async () => {
    await budgets.setBudget("Transport", "1");

    await budgets.assertBudgetCount(2);
    await budgets.assertBudget("Transport", { limit: "1,00 lei", spent: "0,00 lei", remaining: "1,00 lei", level: "green", percent: "0,00%" });
  });
});
