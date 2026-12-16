import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../BasePage";

export class OrderViewPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async openById(id: string): Promise<void> {
        await this.visit(`admin/sales/orders/view/${id}`);
        await expect(this.heading).toBeVisible();
    }

    private get heading(): Locator {
        return this.page.getByText(/Order #/).first();
    }

    private get preOrderPanel(): Locator {
        return this.page.locator(".pre-order-panel").first();
    }

    private get preOrderStatus(): Locator {
        return this.preOrderPanel.locator(".pre-order-panel-status");
    }

    private get relationTable(): Locator {
        return this.preOrderPanel.locator(".pre-order-panel-table");
    }

    private relationRow(label: string): Locator {
        return this.relationTable
            .locator("tbody tr")
            .filter({ hasText: label });
    }

    private get currentRow(): Locator {
        return this.relationTable.locator("tr.pre-order-panel-row-current");
    }

    private get shipmentForm(): Locator {
        return this.page.locator(
            'form[action*="sales/order/shipment"], [href*="shipments/create"]',
        );
    }

    async expectPreOrderPanel(...values: string[]): Promise<void> {
        await expect(this.preOrderPanel).toBeVisible();

        for (const value of values) {
            await expect(this.preOrderPanel).toContainText(value);
        }
    }

    async expectReservationMarkedAsThisOrder(orderId: string): Promise<void> {
        await expect(this.preOrderPanel).toBeVisible();

        const reservation = this.relationRow("Reservation");

        await expect(reservation).toContainText(`#${orderId}`);
        await expect(reservation).toContainText("This order");
        await expect(reservation).toContainText("Paid");
        await expect(this.currentRow).toHaveCount(1);
    }

    async expectBalanceNotRaised(): Promise<void> {
        await expect(this.relationRow("Balance")).toContainText(
            "Not raised yet",
        );
    }

    async expectStatus(status: string): Promise<void> {
        await expect(this.preOrderStatus).toHaveText(status);
    }

    async expectNoPreOrderPanel(): Promise<void> {
        await expect(this.preOrderPanel).toHaveCount(0);
    }

    async expectNotShippable(): Promise<void> {
        await expect(this.shipmentForm).toHaveCount(0);
    }
}
