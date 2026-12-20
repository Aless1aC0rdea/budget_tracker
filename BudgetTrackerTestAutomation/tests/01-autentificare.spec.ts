import { Page, expect, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { navigateTo, navigateToBaseUrl } from "../utils/navigation.util";
import { PASSWORD, emailFor, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";
import { Dashboard } from "../pages/dashboard.po";

/**
 * Fluxul principal de autentificare (spec 3.1, 3.2, 3.3).
 *
 * 1. Go to url: process.env.BASE_URL
 * - expect url to be: BASE_URL/autentificare (utilizatorul neautentificat este redirectionat)
 * - expect menu items to be: Înregistrare, Autentificare, Help
 * - expect username and password fields to be visible
 *
 * 2. Create a new account from the 'Înregistrare' page
 * - expect url to be: BASE_URL/autentificare
 * - expect message: 'Cont creat. Vă puteți autentifica.'
 *
 * 3. Fill in the new username and a wrong password, click 'Autentificare'
 * - expect to stay on BASE_URL/autentificare
 * - expect message: 'Username sau parolă incorectă'
 * - expect username field to keep the typed username
 *
 * 4. Fill in an unknown username and the correct password, click 'Autentificare'
 * - expect the same message (nu se precizeaza care camp e gresit)
 *
 * 5. Fill in the correct username and password, click 'Autentificare'
 * - expect url to be: BASE_URL/panou
 * - expect menu items to be: Panou, Tranzacții, Categorii, Bugete, Rapoarte, Help
 * - expect the username in the menu
 * - expect balance: '0,00 lei' (cont nou, fara tranzactii)
 *
 * 6. Click on 'Deconectare'
 * - expect url to be: BASE_URL/autentificare
 * - expect '/panou' to redirect to BASE_URL/autentificare
 */
test.describe.serial("TC-AUTH: Autentificare și deconectare", () => {
  let page: Page;
  let register: Register;
  let login: Login;
  let dashboard: Dashboard;
  const username = uniqueUsername("auth");
  const password = PASSWORD();

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    register = new Register(page);
    login = new Login(page);
    dashboard = new Dashboard(page);
  });

  test.afterAll(async () => {
    await page.close();
  });

  test(`Go to url: '${process.env.BASE_URL}'`, async () => {
    await navigateToBaseUrl(page);

    await login.assertLoginDefaultState();
    await login.assertMenuItems(["Înregistrare", "Autentificare", "Help"]);
  });

  test("Create a new account", async () => {
    await register.register(username, emailFor(username), password);

    await login.assertLoginDefaultState();
    await login.assertSuccessMessage("Cont creat. Vă puteți autentifica.");
  });

  test("Login with a wrong password", async () => {
    await login.fill(username, "Gresit123");
    await login.clickLogin();

    await login.assertLoginFailed(username);
  });

  test("Login with an unknown username", async () => {
    const unknown = "nuexista" + Date.now();
    await login.fill(unknown, password);
    await login.clickLogin();

    await login.assertLoginFailed(unknown, "Username sau parolă incorectă");
  });

  test("Login with the correct username and password", async () => {
    await login.fill(username, password);
    await login.assertLoginFilledState(username, password);
    await login.clickLogin();

    await dashboard.assertDashboardDefaultState(username);
    await dashboard.assertMenuItems(["Panou", "Tranzacții", "Categorii", "Bugete", "Rapoarte", "Help"]);
    await dashboard.assertBalance("0,00 lei");
  });

  test("Click on 'Deconectare'", async () => {
    await dashboard.logout();

    await login.assertLoginDefaultState();
    await navigateTo(page, "/panou");
    await expect.soft(page).toHaveURL(/\/autentificare$/);
  });
});
