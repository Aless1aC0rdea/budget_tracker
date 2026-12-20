import { Page, expect, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { navigateTo } from "../utils/navigation.util";
import { PASSWORD, emailFor, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";
import { Transactions } from "../pages/transactions.po";

/**
 * Securitate (spec 3.1 și 3.11).
 *
 * 1. Without login, open every protected page - expect redirect to BASE_URL/autentificare
 * 2. Without login, open 'Help' - expect the page to open (spec 3.9)
 * 3. User A adds a transaction; user B opens A's edit address directly in the browser
 *    - expect the 404 page 'Pagina nu există sau nu aveți acces la ea.'
 *    - expect A's transaction not to appear in B's list
 * 4. Search text with SQL ( ' OR '1'='1 ) in the description filter
 *    - expect 'Nu există tranzacții pentru filtrele alese' (textul nu modifică interogarea)
 */
test.describe.serial("TC-SEC: Securitate", () => {
  let page: Page;
  let login: Login;
  let transactions: Transactions;
  const userA = uniqueUsername("seca");
  const userB = uniqueUsername("secb");
  let editUrlOfA = "";

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    login = new Login(page);
    transactions = new Transactions(page);
  });

  test.afterAll(async () => {
    await transactions.logoutAndClose();
  });

  for (const path of ["/panou", "/tranzactii", "/tranzactii/adauga", "/categorii", "/bugete", "/rapoarte"]) {
    test(`Without login, open '${path}'`, async () => {
      await navigateTo(page, path);

      await expect.soft(page).toHaveURL(/\/autentificare$/);
    });
  }

  test("Without login, open 'Help'", async () => {
    await navigateTo(page, "/help");

    await expect.soft(page).toHaveURL(/\/help$/);
    await expect.soft(page.getByRole("heading", { level: 1 })).toHaveText("Help");
  });

  test("User A adds a transaction", async () => {
    const register = new Register(page);
    await register.register(userA, emailFor(userA), PASSWORD());
    await register.register(userB, emailFor(userB), PASSWORD());
    await login.login(userA, PASSWORD());
    await transactions.add({ type: "Venit", amount: "777", category: "Salariu", description: "Secret A" });
    editUrlOfA = await transactions.editUrlOf("Secret A");
    await transactions.logout();

    expect(editUrlOfA).toMatch(/\/tranzactii\/\d+\/editeaza$/);
  });

  test("User B opens A's transaction address", async () => {
    await login.login(userB, PASSWORD());
    await page.goto(editUrlOfA);

    await expect.soft(page.getByText("Pagina nu există sau nu aveți acces la ea.")).toBeVisible();
    await transactions.open();
    await transactions.assertRowAbsent("Secret A");
  });

  test("SQL text in the description filter", async () => {
    await transactions.add({ type: "Venit", amount: "10", category: "Salariu", description: "Salariu B" });
    await transactions.filter({ q: "' OR '1'='1" });

    await transactions.assertNoResults();
  });
});
