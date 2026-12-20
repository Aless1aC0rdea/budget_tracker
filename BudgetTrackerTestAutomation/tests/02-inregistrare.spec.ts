import { Page, test } from "@playwright/test";
import { init } from "../utils/browser.util";
import { emailFor, uniqueUsername } from "../utils/data.util";
import { Register } from "../pages/register.po";
import { Login } from "../pages/login.po";

/**
 * Validarea formularului de înregistrare (spec 3.2) – clase de echivalență și valori limită.
 *
 * | Câmp     | Clasa validă                          | Limite testate        |
 * | Username | 3–20 caractere, doar litere și cifre  | 2, 3, 20, 21          |
 * | Email    | nume@domeniu.extensie, max 100        | fără extensie         |
 * | Parolă   | 8–30 caractere, o literă și o cifră   | 7, 8, 30, 31          |
 *
 * 1. Open 'Înregistrare' - expect empty form and the 'Creează cont' button
 * 2. Submit the empty form - expect a 'required' message under each field
 * 3. Username with 2 characters - expect 'Username-ul trebuie să aibă între 3 și 20 de caractere.'
 * 4. Username with 21 characters - expect the same message
 * 5. Username with a special character ('ana_1') - expect 'Username-ul poate conține doar litere și cifre.'
 * 6. Email without extension ('ana@test') - expect 'Introduceți un email în formatul nume@domeniu.extensie.'
 * 7. Password with 7 / 31 characters - expect 'Parola trebuie să aibă între 8 și 30 de caractere.'
 * 8. Password without digit / without letter - expect 'Parola trebuie să conțină cel puțin o literă și cel puțin o cifră.'
 * 9. Confirmation different from password - expect 'Parolele nu coincid.'
 * 10. Values typed before an error stay in the fields
 * 11. Valid limits: username 3 characters + password 8 characters - expect account created
 * 12. Valid limits: username 20 characters + password 30 characters - expect account created
 * 13. Same username again - expect 'Acest username este deja folosit.'
 */
test.describe.serial("TC-REG: Înregistrare – clase de echivalență și valori limită", () => {
  let page: Page;
  let register: Register;
  let login: Login;

  const valid3 = Date.now().toString(36).slice(-3); // 3 caractere, unice pentru rulare
  const valid20 = uniqueUsername("u").padEnd(20, "x").slice(0, 20);

  test.beforeAll(async ({ browser }) => {
    page = await init(browser);
    register = new Register(page);
    login = new Login(page);
  });

  test.afterAll(async () => {
    await page.close();
  });

  test("Open 'Înregistrare'", async () => {
    await register.open();

    await register.assertRegisterDefaultState();
  });

  test("Submit the empty form", async () => {
    await register.clickCreateAccount();

    await register.assertFieldError("username", "Introduceți username-ul.");
    await register.assertFieldError("email", "Introduceți email-ul.");
    await register.assertFieldError("password", "Introduceți parola.");
    await register.assertFieldError("password_confirmation", "Confirmați parola.");
  });

  test("Username with 2 characters (limita exterioară)", async () => {
    await register.fill("ab", "ab@budget.test", "Parola123");
    await register.clickCreateAccount();

    await register.assertFieldError("username", "Username-ul trebuie să aibă între 3 și 20 de caractere.");
  });

  test("Username with 21 characters (limita exterioară)", async () => {
    await register.fill("a".repeat(21), "a21@budget.test", "Parola123");
    await register.clickCreateAccount();

    await register.assertFieldError("username", "Username-ul trebuie să aibă între 3 și 20 de caractere.");
  });

  test("Username with a special character", async () => {
    await register.fill("ana_1", "ana1@budget.test", "Parola123");
    await register.clickCreateAccount();

    await register.assertFieldError("username", "Username-ul poate conține doar litere și cifre.");
  });

  test("Email without extension", async () => {
    await register.fill("ana1", "ana@test", "Parola123");
    await register.clickCreateAccount();

    await register.assertFieldError("email", "Introduceți un email în formatul nume@domeniu.extensie.");
  });

  test("Password with 7 and 31 characters (limite exterioare)", async () => {
    await register.fill("ana1", "ana1@budget.test", "Parol12");
    await register.clickCreateAccount();
    await register.assertFieldError("password", "Parola trebuie să aibă între 8 și 30 de caractere.");

    await register.fill("ana1", "ana1@budget.test", "P1" + "a".repeat(29));
    await register.clickCreateAccount();
    await register.assertFieldError("password", "Parola trebuie să aibă între 8 și 30 de caractere.");
  });

  test("Password without digit and without letter", async () => {
    await register.fill("ana1", "ana1@budget.test", "Parolafaracifre");
    await register.clickCreateAccount();
    await register.assertFieldError("password", "Parola trebuie să conțină cel puțin o literă și cel puțin o cifră.");

    await register.fill("ana1", "ana1@budget.test", "12345678");
    await register.clickCreateAccount();
    await register.assertFieldError("password", "Parola trebuie să conțină cel puțin o literă și cel puțin o cifră.");
  });

  test("Confirmation different from password", async () => {
    await register.fill("ana1", "ana1@budget.test", "Parola123", "Parola124");
    await register.clickCreateAccount();

    await register.assertFieldError("password_confirmation", "Parolele nu coincid.");
  });

  test("Typed values stay in the fields after an error", async () => {
    await register.fill("ana1", "ana1@budget.test", "Parola123", "Alta123");
    await register.clickCreateAccount();

    await register.assertStillOnRegisterWith("ana1", "ana1@budget.test");
  });

  test("Valid limits: username with 3 characters and password with 8 characters", async () => {
    await register.register(valid3, emailFor(valid3), "Parola12");

    await login.assertLoginDefaultState();
    await login.assertSuccessMessage("Cont creat. Vă puteți autentifica.");
  });

  test("Valid limits: username with 20 characters and password with 30 characters", async () => {
    await register.register(valid20, emailFor(valid20), "P1" + "a".repeat(28));

    await login.assertLoginDefaultState();
    await login.assertSuccessMessage("Cont creat. Vă puteți autentifica.");
  });

  test("Same username again", async () => {
    await register.register(valid3, "altul" + emailFor(valid3), "Parola123");

    await register.assertFieldError("username", "Acest username este deja folosit.");
  });
});
