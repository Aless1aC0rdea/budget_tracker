import { defineConfig, devices } from "@playwright/test";
import dotenv from "dotenv";

export const testTimeout = 30 * 1000;
export const expectTimeout = 5 * 1000;

dotenv.config();
export default defineConfig({
  testDir: "./tests",
  timeout: testTimeout,
  expect: {
    timeout: expectTimeout,
  },
  fullyParallel: false,
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 2 : 0,
  workers: 1,
  reporter: [["html", { open: "never" }], ["list"]],
  use: {
    actionTimeout: 0,
    baseURL: process.env.BASE_URL,
    trace: "on",
    screenshot: "only-on-failure",
    viewport: { width: 1920, height: 1080 },
    locale: "ro-RO",
  },
  projects: [
    {
      name: "chromium",
      use: {
        ...devices["Desktop Chrome"],
        // Optional: CHROME_PATH in .env pentru a folosi un Chrome deja instalat
        ...(process.env.CHROME_PATH
          ? { launchOptions: { executablePath: process.env.CHROME_PATH } }
          : {}),
      },
    },
  ],
});
