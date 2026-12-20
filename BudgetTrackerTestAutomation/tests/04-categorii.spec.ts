import { Page, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { PASSWORD, emailFor, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";
import { Categories } from "../pages/categories.po";
import { Transactions } from "../pages/transactions.po";

/**
 * Pagina Categorii (spec 3.6).
 *
 * Numele – clase de echivalență și valori limită: 1 caracter (eroare), 2 (valid), 30 (valid), 31 (eroare).
 *
 * 1. Open 'Categorii' for a new account - expect the predefined categories
 *    (cheltuieli: Mâncare, Chirie, Utilități, Transport, Sănătate, Distracție, Altele;
 *     venituri: Salariu, Bursă, Alte venituri)
 * 2. Add 'Cadouri' (Cheltuială) - expect 'Categoria a fost salvată.' and the category in the list
 * 3. Add 'Cadouri' (Cheltuială) again - expect 'Există deja o categorie cu acest nume și acest tip.'
 * 4. Add 'Cadouri' (Venit) - expect saved (unicitatea este pe nume + tip)
 * 5. Name with 1 / 31 characters - expect 'Numele trebuie să aibă între 2 și 30 de caractere.'
 * 6. Name with 2 / 30 characters - expect saved
 * 7. Rename 'Cadouri' (Cheltuială) to 'Cadouri Crăciun' - expect the new name in the list
 * 8. Delete 'Cadouri Crăciun' -> 'Nu' - expect it is still listed
 * 9. Delete 'Cadouri Crăciun' -> 'Da' - expect 'Categoria a fost ștearsă.' and it is gone
 * 10. Delete 'Transport' after adding a transaction in it -
 *     expect 'Categoria are tranzacții și nu poate fi ștearsă' and it is still listed
 */
test.describe.serial("TC-CAT: Categorii", () => {
  let page: Page;
  let categories: Categories;
  const username = uniqueUsername("cat");

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    categories = new Categories(page);
    await new Register(page).register(username, emailFor(username), PASSWORD());
    await new Login(page).login(username, PASSWORD());
  });

  test.afterAll(async () => {
    await categories.logoutAndClose();
  });

  test("Predefined categories of a new account", async () => {
    await categories.open();

    await categories.assertCategories("expense", ["Mâncare", "Chirie", "Utilități", "Transport", "Sănătate", "Distracție", "Altele"]);
    await categories.assertCategories("income", ["Salariu", "Bursă", "Alte venituri"]);
  });

  test("Add 'Cadouri' (Cheltuială)", async () => {
    await categories.add("Cadouri", "Cheltuială");

    await categories.assertSuccessMessage("Categoria a fost salvată.");
    await categories.assertHasCategory("expense", "Cadouri");
  });

  test("Add 'Cadouri' (Cheltuială) again", async () => {
    await categories.add("Cadouri", "Cheltuială");

    await categories.assertFieldError("name", "Există deja o categorie cu acest nume și acest tip.");
  });

  test("Add 'Cadouri' (Venit)", async () => {
    await categories.add("Cadouri", "Venit");

    await categories.assertSuccessMessage("Categoria a fost salvată.");
    await categories.assertHasCategory("income", "Cadouri");
  });

  test("Name with 1 and 31 characters (limite exterioare)", async () => {
    await categories.add("A", "Cheltuială");
    await categories.assertFieldError("name", "Numele trebuie să aibă între 2 și 30 de caractere.");

    await categories.add("B".repeat(31), "Cheltuială");
    await categories.assertFieldError("name", "Numele trebuie să aibă între 2 și 30 de caractere.");
  });

  test("Name with 2 and 30 characters (limite interioare)", async () => {
    await categories.add("Ab", "Cheltuială");
    await categories.assertHasCategory("expense", "Ab");

    await categories.add("C".repeat(30), "Cheltuială");
    await categories.assertHasCategory("expense", "C".repeat(30));
  });

  test("Rename 'Cadouri' to 'Cadouri Crăciun'", async () => {
    await categories.clickRowAction("expense", "Cadouri", "Redenumește");
    await categories.rename("Cadouri Crăciun");

    await categories.assertSuccessMessage("Categoria a fost salvată.");
    await categories.assertHasCategory("expense", "Cadouri Crăciun");
    await categories.assertNoCategory("expense", "Cadouri");
  });

  test("Delete 'Cadouri Crăciun' -> 'Nu'", async () => {
    await categories.clickRowAction("expense", "Cadouri Crăciun", "Șterge");
    await categories.confirmDelete("Nu");

    await categories.assertHasCategory("expense", "Cadouri Crăciun");
  });

  test("Delete 'Cadouri Crăciun' -> 'Da'", async () => {
    await categories.clickRowAction("expense", "Cadouri Crăciun", "Șterge");
    await categories.confirmDelete("Da");

    await categories.assertSuccessMessage("Categoria a fost ștearsă.");
    await categories.assertNoCategory("expense", "Cadouri Crăciun");
  });

  test("A category with transactions cannot be deleted", async () => {
    await new Transactions(page).add({ type: "Cheltuială", amount: "20", category: "Transport", description: "Taxi" });
    await categories.open();
    await categories.clickRowAction("expense", "Transport", "Șterge");

    await categories.assertErrorMessage("Categoria are tranzacții și nu poate fi ștearsă");
    await categories.assertHasCategory("expense", "Transport");
  });
});
