import { Locator, expect } from "@playwright/test";
import { Base } from "./base.po";
import { navigateTo } from "../utils/navigation.util";

/** Pagina Inregistrare (spec 3.2). */
export class Register extends Base {
  async open(): Promise<void> {
    await navigateTo(this.page, "/inregistrare");
  }

  async fill(username: string, email: string, password: string, confirmation: string = password): Promise<void> {
    await this.username.fill(username);
    await this.email.fill(email);
    await this.password.fill(password);
    await this.passwordConfirmation.fill(confirmation);
  }

  async clickCreateAccount(): Promise<void> {
    await this.createAccountButton.click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async register(username: string, email: string, password: string): Promise<void> {
    await this.open();
    await this.fill(username, email, password);
    await this.clickCreateAccount();
  }

  async assertRegisterDefaultState(): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/inregistrare$/);
    await expect.soft(this.username).toBeVisible();
    await expect.soft(this.email).toBeVisible();
    await expect.soft(this.password).toBeVisible();
    await expect.soft(this.passwordConfirmation).toBeVisible();
    await expect.soft(this.createAccountButton).toHaveText("Creează cont");
  }

  /** Formularul cu erori nu se salveaza si valorile introduse raman in campuri (spec 3.1). */
  async assertStillOnRegisterWith(username: string, email: string): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/inregistrare$/);
    await expect.soft(this.username).toHaveValue(username);
    await expect.soft(this.email).toHaveValue(email);
  }

  private readonly username: Locator = this.page.getByLabel("Username");
  private readonly email: Locator = this.page.getByLabel("Email");
  private readonly password: Locator = this.page.getByLabel("Parolă", { exact: true });
  private readonly passwordConfirmation: Locator = this.page.getByLabel("Confirmare parolă");
  private readonly createAccountButton: Locator = this.page.locator("#register-button");
}
