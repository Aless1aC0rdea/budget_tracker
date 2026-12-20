import { Locator, expect } from "@playwright/test";
import { Base } from "./base.po";
import { navigateTo } from "../utils/navigation.util";

/** Pagina Categorii (spec 3.6). */
export class Categories extends Base {
  async open(): Promise<void> {
    await navigateTo(this.page, "/categorii");
  }

  async add(name: string, type: "Venit" | "Cheltuială"): Promise<void> {
    await this.open();
    await this.name.fill(name);
    await this.page.getByRole("radio", { name: type, exact: true }).check();
    await this.addButton.click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async clickRowAction(table: "expense" | "income", name: string, action: "Redenumește" | "Șterge"): Promise<void> {
    await this.tableRows(table).filter({ hasText: name }).getByRole("link", { name: action }).click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async rename(newName: string): Promise<void> {
    await this.name.fill(newName);
    await this.page.locator("#save-category").click();
    await this.page.waitForLoadState("domcontentloaded");
  }

  async confirmDelete(answer: "Da" | "Nu"): Promise<void> {
    await (answer === "Da" ? this.confirmYes : this.confirmNo).click();
    await this.page.waitForURL(/\/categorii$/);
  }

  /** Numele afisate, fara eticheta „· predefinită”. */
  async names(table: "expense" | "income"): Promise<string[]> {
    const texts = await this.tableRows(table).locator("td:first-child").allTextContents();
    // Fara eticheta „· predefinită” / „· predefined”
    return texts.map((t) => t.split("·")[0].trim());
  }

  async assertCategories(table: "expense" | "income", expected: string[]): Promise<void> {
    expect.soft((await this.names(table)).sort()).toEqual([...expected].sort());
  }

  async assertHasCategory(table: "expense" | "income", name: string): Promise<void> {
    expect.soft(await this.names(table)).toContain(name);
  }

  async assertNoCategory(table: "expense" | "income", name: string): Promise<void> {
    expect.soft(await this.names(table)).not.toContain(name);
  }

  private tableRows(table: "expense" | "income"): Locator {
    return this.page.locator(`#categories-${table} tbody tr`);
  }

  private readonly name: Locator = this.page.getByLabel("Nume");
  private readonly addButton: Locator = this.page.locator("#add-category");
  private readonly confirmYes: Locator = this.page.locator("#confirm-yes");
  private readonly confirmNo: Locator = this.page.locator("#confirm-no");
}
