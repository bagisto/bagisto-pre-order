import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../BasePage";

const LISTING_PATH = "admin/pre-orders";

export class PreOrdersPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<void> {
        await this.visit(LISTING_PATH);
    }

    private get heading(): Locator {
        return this.page.getByText("Preorders", { exact: true }).first();
    }

    async openAndWaitForDatagrid(): Promise<number> {
        const datagridResponse = this.page.waitForResponse(
            (response) =>
                response.url().includes("/admin/pre-orders") &&
                response.request().method() === "GET" &&
                (response.request().headers()["x-requested-with"] ?? "") ===
                    "XMLHttpRequest",
        );

        await this.open();

        return (await datagridResponse).status();
    }

    async expectHeadingVisible(): Promise<void> {
        await expect(this.heading).toBeVisible();
    }

    async expectColumnVisible(label: string): Promise<void> {
        await expect(
            this.page.getByText(label).filter({ visible: true }).first(),
        ).toBeVisible();
    }

    async expectColumnHeaders(...labels: string[]): Promise<void> {
        for (const label of labels) {
            await expect(
                this.page
                    .getByText(label, { exact: true })
                    .filter({ visible: true })
                    .first(),
            ).toBeVisible();
        }
    }

    async expectDatedRow(): Promise<void> {
        await expect(
            this.rows.filter({ hasText: /\d{1,2} \w{3} \d{4}/ }).first(),
        ).toBeVisible();
    }

    async expectRowWithText(text: string): Promise<void> {
        await expect(this.rows.filter({ hasText: text }).first()).toBeVisible();
    }

    async orderIdOfRowWith(text: string): Promise<string> {
        const row = this.rows.filter({ hasText: text }).first();

        return (
            await row
                .locator('a[href*="/admin/sales/orders/view/"]')
                .first()
                .getAttribute("href")
        )
            ?.split("/")
            .pop() as string;
    }

    private get rows(): Locator {
        return this.page.locator(".row");
    }
}
