import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../../BasePage";

const MOBILE_VIEWPORT = { width: 390, height: 844 };

export class OrderViewPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async openById(id: string): Promise<void> {
        await this.visit(`customer/account/orders/view/${id}`);
        await expect(this.heading).toBeVisible();
    }

    private get heading(): Locator {
        return this.page.getByText(/Order #/).first();
    }

    private get preOrderBanner(): Locator {
        return this.page.locator(".pre-order-banner").first();
    }

    private get remainingHeader(): Locator {
        return this.page.locator('th:has-text("Remaining")');
    }

    private get remainingCell(): Locator {
        return this.page.locator('td[data-value="Remaining"]');
    }

    private get panels(): Locator {
        return this.page.locator(".pre-order-panel");
    }

    private get visiblePanel(): Locator {
        return this.panels.filter({ visible: true }).first();
    }

    private relationRow(label: string): Locator {
        return this.visiblePanel
            .locator(".pre-order-panel-table tbody tr")
            .filter({ hasText: label });
    }

    private get completePreorderLink(): Locator {
        return this.page.locator(".pre-order-cta");
    }

    private get awaitingStockNote(): Locator {
        return this.page.locator(".pre-order-note");
    }

    async expectPreOrderBanner(): Promise<void> {
        await expect(this.preOrderBanner).toBeVisible();
        await expect(this.preOrderBanner).toContainText("preorder");
    }

    async expectRemainingColumn(): Promise<void> {
        await expect(this.remainingHeader.first()).toBeVisible();
        await expect(this.remainingCell.first()).not.toBeEmpty();
    }

    async expectRelation(orderId: string): Promise<void> {
        await expect(this.visiblePanel).toBeVisible();

        const reservation = this.relationRow("Reservation");

        await expect(reservation).toContainText(`#${orderId}`);
        await expect(reservation).toContainText("This order");
        await expect(this.relationRow("Balance")).toBeVisible();
    }

    async expectRelationOnBothLayouts(): Promise<void> {
        await expect(this.panels).toHaveCount(2);
    }

    async expectNoPaymentAction(): Promise<void> {
        await expect(this.completePreorderLink).toHaveCount(0);
        await expect(this.awaitingStockNote).toHaveCount(0);
    }

    async expectRelationRestacksOnMobile(): Promise<void> {
        await this.page.setViewportSize(MOBILE_VIEWPORT);
        await this.page.waitForTimeout(400);

        const labels = this.page
            .locator(".pre-order-panel-table td[data-label]")
            .filter({ visible: true });

        await expect(labels.first()).toBeVisible();

        const stacked = await labels.first().evaluate((cell) => {
            const row = cell.closest("tr") as HTMLElement;

            return (
                getComputedStyle(cell).display === "flex" &&
                row.getBoundingClientRect().width <= window.innerWidth
            );
        });

        expect(stacked).toBe(true);
    }

    async expectNoHorizontalOverflow(): Promise<void> {
        const overflows = await this.page.evaluate(
            () =>
                document.documentElement.scrollWidth >
                document.documentElement.clientWidth + 1,
        );

        expect(overflows).toBe(false);
    }
}
