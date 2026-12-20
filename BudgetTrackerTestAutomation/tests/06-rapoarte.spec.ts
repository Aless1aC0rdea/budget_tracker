import { Page, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { PASSWORD, emailFor, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";
import { Transactions } from "../pages/transactions.po";
import { Reports } from "../pages/reports.po";

const MONTHS = ["Ianuarie", "Februarie", "Martie", "Aprilie", "Mai", "Iunie", "Iulie", "August", "Septembrie", "Octombrie", "Noiembrie", "Decembrie"];

/**
 * Pagina Rapoarte (spec 3.8).
 *
 * Date de test (luna curentă): venit Salariu 3.000,00; cheltuieli Chirie 900,00 și Mâncare 600,00.
 *
 * 1. Open 'Rapoarte' - expect the current month by default: 'Raport pentru <Luna> <An>'
 * - expect totals: venituri 3.000,00 lei, cheltuieli 1.500,00 lei, diferență 1.500,00 lei
 * - expect the table: Chirie 900,00 lei 60,0%; Mâncare 600,00 lei 40,0%
 * - expect the pie chart and the 6-month bar chart to be visible
 *
 * 2. Choose a month without transactions (ianuarie, anul trecut)
 * - expect 'Nu există tranzacții în luna selectată' instead of the table and the charts
 * - expect totals 0,00 lei
 */
test.describe.serial("TC-RAP: Rapoarte", () => {
  let page: Page;
  let reports: Reports;
  const username = uniqueUsername("rap");
  const now = new Date();

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    reports = new Reports(page);
    await new Register(page).register(username, emailFor(username), PASSWORD());
    await new Login(page).login(username, PASSWORD());
    const transactions = new Transactions(page);
    await transactions.add({ type: "Venit", amount: "3000", category: "Salariu", description: "Salariu" });
    await transactions.add({ type: "Cheltuială", amount: "900", category: "Chirie", description: "Chirie" });
    await transactions.add({ type: "Cheltuială", amount: "600", category: "Mâncare", description: "Mancare" });
  });

  test.afterAll(async () => {
    await reports.logoutAndClose();
  });

  test("Open 'Rapoarte' (luna curentă)", async () => {
    await reports.open();

    await reports.assertHeading(`Raport pentru ${MONTHS[now.getMonth()]} ${now.getFullYear()}`);
    await reports.assertTotals("3.000,00 lei", "1.500,00 lei", "1.500,00 lei");
    await reports.assertCategoryRows([
      ["Chirie", "900,00 lei", "60,0%"],
      ["Mâncare", "600,00 lei", "40,0%"],
    ]);
    await reports.assertChartsVisible();
  });

  test("Choose a month without transactions", async () => {
    await reports.chooseMonth("Ianuarie", String(now.getFullYear() - 1));

    await reports.assertHeading(`Raport pentru Ianuarie ${now.getFullYear() - 1}`);
    await reports.assertNoTransactionsMessage();
    await reports.assertTotals("0,00 lei", "0,00 lei", "0,00 lei");
  });
});
