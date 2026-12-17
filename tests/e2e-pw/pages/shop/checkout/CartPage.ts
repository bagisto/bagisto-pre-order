import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../BasePage";

export class CartPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<void> {
        await this.visit("checkout/cart");
    }

    private get preOrderNotice(): Locator {
        return this.page.locator(".preorder-card");
    }

    async expectPreOrderNotice(): Promise<void> {
        await expect(this.preOrderNotice.first()).toBeVisible();
    }

    async expectNoticeText(text: string): Promise<void> {
        await expect(this.preOrderNotice.first()).toContainText(text);
    }
}
