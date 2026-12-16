import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../../BasePage";
import { ProductEditPage } from "./ProductEditPage";

export type SimpleProductSeed = {
    sku: string;
    name: string;
    urlKey: string;
    price: string;
    weight: string;
};

export type ConfigurableProductSeed = {
    sku: string;
    name: string;
    urlKey: string;
};

const STOCK_ATTRIBUTE_FAMILY = "Default";

const OPTIONS_TO_KEEP_PER_ATTRIBUTE = [2, 1];

export class ProductCreatePage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<void> {
        await this.visit("admin/catalog/products");
        await expect(this.createButton).toBeVisible();
    }

    private get createButton(): Locator {
        return this.page.getByRole("button", { name: "Create Product" });
    }

    private get typeSelect(): Locator {
        return this.page.locator('select[name="type"]');
    }

    private get familySelect(): Locator {
        return this.page.locator('select[name="attribute_family_id"]');
    }

    private get skuInput(): Locator {
        return this.page.locator('input[name="sku"]:visible');
    }

    private get saveProductButton(): Locator {
        return this.page.getByRole("button", { name: "Save Product" });
    }

    private get configurableAttributesHeading(): Locator {
        return this.page.locator('p:has-text("Configurable Attributes")');
    }

    private get selectAllVariantsCheckbox(): Locator {
        return this.page.locator(".icon-uncheckbox").first();
    }

    private get selectActionButton(): Locator {
        return this.page.getByRole("button", { name: "Select Action " });
    }

    private get editPricesOption(): Locator {
        return this.page.getByText("Edit Prices");
    }

    private get editInventoriesOption(): Locator {
        return this.page.getByText("Edit Inventories");
    }

    private get agreeButton(): Locator {
        return this.page.getByRole("button", { name: "Agree", exact: true });
    }

    private get bulkPriceInput(): Locator {
        return this.page.locator('input[name="price"]');
    }

    private get bulkInventoryInput(): Locator {
        return this.page.locator('input[name="inventories\\[1\\]"]');
    }

    private get applyToAllButton(): Locator {
        return this.page.getByRole("button", { name: "Apply to All" });
    }

    private get modalSaveButton(): Locator {
        return this.page.getByRole("button", { name: "Save", exact: true });
    }

    async createSimplePreorderProduct(seed: SimpleProductSeed): Promise<void> {
        await this.startCreation(
            "simple",
            { label: STOCK_ATTRIBUTE_FAMILY },
            seed.sku,
        );

        const editPage = new ProductEditPage(this.page);

        await editPage.waitForForm();
        await editPage.fillCommonDetails(seed);
        await editPage.setInventory("0");
        await editPage.enableAllowPreorder();
        await editPage.saveAndExpectUpdated();
    }

    async createConfigurablePreorderProduct(
        seed: ConfigurableProductSeed,
    ): Promise<void> {
        await this.startCreation(
            "configurable",
            { label: STOCK_ATTRIBUTE_FAMILY },
            seed.sku,
        );

        await expect(this.configurableAttributesHeading).toBeVisible();

        await this.trimConfigurableOptions();

        const created = this.page.waitForResponse(
            (response) =>
                response.request().method() === "POST" &&
                response.url().includes("catalog/products/create"),
        );

        await this.saveProductButton.click();

        expect((await created).status()).toBeLessThan(400);

        await this.page.waitForURL(/catalog\/products\/edit\/\d+/);

        const editPage = new ProductEditPage(this.page);

        await editPage.waitForForm();
        await editPage.fillBaseDetails(seed);

        await this.applyBulkVariantValue(
            this.editPricesOption,
            this.bulkPriceInput,
            "100",
        );

        await this.applyBulkVariantValue(
            this.editInventoriesOption,
            this.bulkInventoryInput,
            "0",
        );

        await editPage.enableAllowPreorder();
        await editPage.saveAndExpectUpdated();
    }

    private async startCreation(
        type: string,
        family: { label: string },
        sku: string,
    ): Promise<void> {
        await this.open();
        await this.createButton.click();
        await expect(this.typeSelect).toBeVisible();

        await this.typeSelect.selectOption(type);
        await this.familySelect.selectOption(family);
        await this.skuInput.fill(sku);
        await this.saveProductButton.click();
    }

    private async applyBulkVariantValue(
        editOption: Locator,
        input: Locator,
        value: string,
    ): Promise<void> {
        await this.selectAllVariantsCheckbox.click();
        await this.selectActionButton.click();
        await editOption.click();
        await this.agreeButton.click();

        await input.waitFor({ state: "visible" });
        await input.fill(value);

        await this.applyToAllButton.click();
        await this.modalSaveButton.click();

        await expect(input).toBeHidden();
    }

    private async trimConfigurableOptions(): Promise<void> {
        const blocks = this.configurableAttributeBlocks;

        const blockCount = await blocks.count();

        for (let index = 0; index < blockCount; index++) {
            const keep =
                OPTIONS_TO_KEEP_PER_ATTRIBUTE[
                    Math.min(index, OPTIONS_TO_KEEP_PER_ATTRIBUTE.length - 1)
                ];

            const options = blocks.nth(index).locator("p");

            for (let left = await options.count(); left > keep; left--) {
                await options.last().locator("span.icon-cross").click();

                await expect(options).toHaveCount(left - 1);
            }
        }
    }

    private get configurableAttributeBlocks(): Locator {
        return this.page
            .locator("div")
            .filter({ has: this.page.locator("> label") })
            .filter({ has: this.page.locator("p > span.icon-cross") });
    }
}
