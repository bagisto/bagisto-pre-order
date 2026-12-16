import {
    expect,
    type FrameLocator,
    type Locator,
    type Page,
} from "@playwright/test";
import { BasePage } from "../../../BasePage";

export type ProductBaseDetails = {
    name: string;
    urlKey: string;
};

export type ProductDetails = ProductBaseDetails & {
    price: string;
    weight: string;
};

export class ProductEditPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    private get skuInput(): Locator {
        return this.page.locator("#sku");
    }

    private get nameInput(): Locator {
        return this.page.locator("#name");
    }

    private get urlKeyInput(): Locator {
        return this.page.locator('input[name="url_key"]');
    }

    private get priceInput(): Locator {
        return this.page.locator("#price");
    }

    private get weightInput(): Locator {
        return this.page.locator("#weight");
    }

    private get inventoryInput(): Locator {
        return this.page.locator('input[name="inventories\\[1\\]"]');
    }

    private get allowPreorderCheckbox(): Locator {
        return this.page.locator(
            'input[type="checkbox"][name="allow_preorder"]',
        );
    }

    private get allowPreorderToggle(): Locator {
        return this.page.locator(
            'label:has(input[type="checkbox"][name="allow_preorder"])',
        );
    }

    private get saveButton(): Locator {
        return this.page.getByRole("button", { name: "Save Product" });
    }

    async waitForForm(): Promise<void> {
        await expect(this.saveButton).toBeVisible();
        await expect(this.skuInput).toHaveValue(/.+/);
    }

    async fillBaseDetails(details: ProductBaseDetails): Promise<void> {
        await this.nameInput.fill(details.name);
        await this.fillEditor("#short_description_ifr", details.name);
        await this.fillEditor("#description_ifr", details.name);
        await this.urlKeyInput.fill(details.urlKey);
    }

    async fillCommonDetails(details: ProductDetails): Promise<void> {
        await this.fillBaseDetails(details);
        await this.priceInput.fill(details.price);
        await this.weightInput.fill(details.weight);
    }

    async setInventory(quantity: string): Promise<void> {
        await this.inventoryInput.fill(quantity);
    }

    async enableAllowPreorder(): Promise<void> {
        if (!(await this.allowPreorderCheckbox.isChecked())) {
            await this.allowPreorderToggle.click();
        }

        await expect(this.allowPreorderCheckbox).toBeChecked();
    }

    async saveAndExpectUpdated(): Promise<void> {
        const saved = this.page.waitForResponse(
            (response) =>
                response.request().method() === "POST" &&
                /catalog\/products\/edit\/\d+/.test(response.url()),
        );

        await this.saveButton.click();

        expect((await saved).status()).toBeLessThan(400);

        await this.page.waitForURL(/catalog\/products(\?.*)?$/);
    }

    private async fillEditor(
        iframeSelector: string,
        content: string,
    ): Promise<void> {
        const frame: FrameLocator = this.page.frameLocator(iframeSelector);
        const body = frame.locator("body");

        await expect(body).toBeVisible();

        await body.click();
        await body.press("Control+a");
        await body.press("Delete");
        await body.pressSequentially(content);

        await expect(body).toContainText(content);
    }
}
