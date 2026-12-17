import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../BasePage";

export class ProductPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async openByUrlKey(urlKey: string): Promise<void> {
        await this.visit(urlKey);
    }

    private get preorderButton(): Locator {
        return this.page.getByRole("button", { name: "Preorder", exact: true });
    }

    private get variantSelects(): Locator {
        return this.page.locator('select[name^="super_attribute"]');
    }

    private get selectedVariantInput(): Locator {
        return this.page.locator("#selected_configurable_option");
    }

    async expectPreorderButtonVisible(): Promise<void> {
        await expect(this.preorderButton).toBeVisible();
    }

    async selectFirstAvailableVariant(): Promise<void> {
        const maxAttributes = 6;

        for (let step = 0; step < maxAttributes; step++) {
            if ((await this.selectedVariantInput.inputValue()) !== "") {
                break;
            }

            if (!(await this.selectNextPendingAttribute())) {
                break;
            }
        }

        await expect(this.selectedVariantInput).not.toHaveValue("");
    }

    private async selectNextPendingAttribute(): Promise<boolean> {
        if (await this.selectNextPendingDropdown()) {
            return true;
        }

        return this.selectNextPendingSwatch();
    }

    private async selectNextPendingDropdown(): Promise<boolean> {
        const count = await this.variantSelects.count();

        for (let index = 0; index < count; index++) {
            const select = this.variantSelects.nth(index);

            if (
                (await select.isEnabled()) &&
                (await select.inputValue()) === ""
            ) {
                await select.selectOption({ index: 1 });

                return true;
            }
        }

        return false;
    }

    private async selectNextPendingSwatch(): Promise<boolean> {
        const radios = this.page.locator(
            'input[type="radio"][name^="super_attribute"]',
        );
        const count = await radios.count();
        const handledGroups = new Set<string>();

        for (let index = 0; index < count; index++) {
            const radio = radios.nth(index);
            const name = await radio.getAttribute("name");

            if (!name || handledGroups.has(name)) {
                continue;
            }

            handledGroups.add(name);

            const checkedInGroup = await this.page
                .locator(`input[type="radio"][name="${name}"]:checked`)
                .count();

            if (checkedInGroup === 0 && (await radio.isEnabled())) {
                await radio.check({ force: true });

                return true;
            }
        }

        return false;
    }

    async placePreorderAndExpectAddedToCart(): Promise<void> {
        const added = this.page.waitForResponse(
            (response) =>
                response.request().method() === "POST" &&
                response.url().includes("api/checkout/cart"),
        );

        await this.preorderButton.click();

        expect((await added).status()).toBe(200);
    }
}
