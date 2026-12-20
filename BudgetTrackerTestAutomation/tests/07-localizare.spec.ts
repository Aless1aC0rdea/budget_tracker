import { Page, expect, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { PASSWORD, emailFor, enDate, roDate, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";
import { Transactions } from "../pages/transactions.po";
import { Categories } from "../pages/categories.po";

/**
 * Localizare RO / EN (spec 3.10).
 *
 * | Element           | Română          | Engleză        |
 * | Format dată       | ZZ.LL.AAAA      | MM/DD/YYYY     |
 * | Monedă            | 1.250,50 lei    | RON 1,250.50   |
 * | Categorie predef. | Mâncare         | Food           |
 * | Categorie proprie | Cadouri         | Cadouri (nu se traduce) |
 *
 * 1. Add an expense of 1.250,50 lei in 'Mâncare' and a custom category 'Cadouri' - expect Romanian formats
 * 2. Click 'EN' on 'Tranzacții' - expect to stay on /tranzactii, English menu and English formats
 * 3. Open 'Categories' - expect English still active, 'Food' translated, 'Cadouri' not translated
 * 4. Log out and log in again - expect English to be kept for the account
 * 5. Click 'RO' - expect Romanian again
 */
test.describe.serial("TC-LOC: Localizare RO / EN", () => {
  let page: Page;
  let login: Login;
  let transactions: Transactions;
  let categories: Categories;
  const username = uniqueUsername("loc");

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    login = new Login(page);
    transactions = new Transactions(page);
    categories = new Categories(page);
    await new Register(page).register(username, emailFor(username), PASSWORD());
    await login.login(username, PASSWORD());
  });

  test.afterAll(async () => {
    await transactions.logoutAndClose();
  });

  test("Romanian formats (implicit)", async () => {
    await categories.add("Cadouri", "Cheltuială");
    await transactions.add({ type: "Cheltuială", amount: "1250,50", category: "Mâncare", description: "Cumparaturi" });

    await transactions.assertRow("Cumparaturi", [roDate(), "Cheltuială", "Mâncare", "Cumparaturi", "1.250,50 lei"]);
  });

  test("Click 'EN' on 'Tranzacții'", async () => {
    await transactions.switchLanguage("EN");

    await expect.soft(page).toHaveURL(/\/tranzactii$/);
    await transactions.assertMenuItems(["Dashboard", "Transactions", "Categories", "Budgets", "Reports", "Help"]);
    await transactions.assertRow("Cumparaturi", [enDate(), "Expense", "Food", "Cumparaturi", "RON 1,250.50"]);
  });

  test("Open 'Categories' – English is kept between pages", async () => {
    await transactions.clickMenu("Categories");

    await expect.soft(page.getByRole("heading", { level: 1 })).toHaveText("Categories");
    await categories.assertHasCategory("expense", "Food");
    await categories.assertHasCategory("expense", "Cadouri");
  });

  test("Log out and log in again – English is kept for the account", async () => {
    await transactions.logout();
    await login.assertLoginDefaultState("Log in");

    await login.fill(username, PASSWORD());
    await login.clickLogin();
    await expect.soft(page.getByRole("heading", { level: 1 })).toHaveText("Dashboard");
  });

  test("Click 'RO'", async () => {
    await transactions.switchLanguage("RO");

    await expect.soft(page.getByRole("heading", { level: 1 })).toHaveText("Panou");
    await transactions.assertMenuItems(["Panou", "Tranzacții", "Categorii", "Bugete", "Rapoarte", "Help"]);
  });
});
