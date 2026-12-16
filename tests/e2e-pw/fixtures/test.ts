import {
    test as base,
    expect,
    type BrowserContext,
    type Page,
} from "@playwright/test";
import { AdminDashboardPage } from "../pages/admin/DashboardPage";
import { AdminLoginPage } from "../pages/admin/LoginPage";
import { env, type Env } from "../utils/env";

type Fixtures = {
    env: Env;
    adminContext: () => Promise<BrowserContext>;
};

const hideDebugBar = async (target: Page | BrowserContext): Promise<void> => {
    await target.addInitScript(() => {
        const injectHideRule = () => {
            const style = document.createElement("style");
            style.textContent = ".phpdebugbar { display: none !important; }";
            (document.head ?? document.documentElement).appendChild(style);
        };

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", injectHideRule);
        } else {
            injectHideRule();
        }
    });
};

export const test = base.extend<Fixtures>({
    env: async ({}, use) => {
        await use(env);
    },

    page: async ({ page }, use) => {
        await hideDebugBar(page);

        await use(page);
    },

    adminContext: async ({ browser, env }, use) => {
        const contexts: BrowserContext[] = [];

        await use(async () => {
            const context = await browser.newContext({
                baseURL: `${env.baseUrl}/`,
            });

            contexts.push(context);

            await hideDebugBar(context);

            const page = await context.newPage();

            const login = new AdminLoginPage(page);
            await login.open();

            /**
             * A context opened inside a test inherits the project's storage state, so it may
             * already be authenticated and the login page redirects away. Credentials are
             * only submitted when the form is actually there, which is the case once a
             * customer login has invalidated the stored session.
             */
            if (await page.locator('input[name="email"]').count()) {
                await login.submitCredentials(
                    env.adminEmail,
                    env.adminPassword,
                );

                const dashboard = new AdminDashboardPage(page);
                await dashboard.waitUntilLoaded();
            }

            await page.close();

            return context;
        });

        for (const context of contexts) {
            await context.close();
        }
    },
});

export { expect };
