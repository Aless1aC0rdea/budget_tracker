import { Locator, expect } from "@playwright/test";
import { Base } from "./base.po";
import { navigateTo } from "../utils/navigation.util";

/** Pagina Autentificare (spec 3.3). */
export class Login extends Base {
  async open(): Promise<void> {
    await navigateTo(this.page, "/autentificare");
  }

  async fill(username: string, password: string): Promise<void> {
    await this.username.clear();
    await this.username.fill(username);
    await this.password.clear();
    await this.password.fill(password);
  }

  async clickLogin(): Promise<void> {
    await this.loginButton.click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async login(username: string, password: string): Promise<void> {
    await this.open();
    await this.fill(username, password);
    await this.clickLogin();
    await this.page.waitForURL(/\/panou$/);
  }

  async assertLoginDefaultState(heading: string = "Autentificare"): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/autentificare$/);
    await expect.soft(this.page.getByRole("heading", { level: 1 })).toHaveText(heading);
    await expect.soft(this.username).toBeVisible();
    await expect.soft(this.password).toBeVisible();
    await expect.soft(this.loginButton).toBeEnabled();
  }

  async assertLoginFilledState(username: string, password: string): Promise<void> {
    await expect.soft(this.username).toHaveValue(username);
    await expect.soft(this.password).toHaveValue(password);
    // Parola nu se vede in clar
    await expect.soft(this.password).toHaveAttribute("type", "password");
  }

  /** Spec 3.3: date gresite -> mesaj care nu spune care dintre ele este gresita. */
  async assertLoginFailed(username: string, message: string = "Username sau parolă incorectă"): Promise<void> {
    await expect.soft(this.page).toHaveURL(/\/autentificare$/);
    await expect.soft(this.loginError).toHaveText(message);
    await expect.soft(this.username).toHaveValue(username);
  }

  private readonly username: Locator = this.page.locator("#username");
  private readonly password: Locator = this.page.locator("#password");
  private readonly loginButton: Locator = this.page.locator("#login-button");
  private readonly loginError: Locator = this.page.locator("#login-error");
}
