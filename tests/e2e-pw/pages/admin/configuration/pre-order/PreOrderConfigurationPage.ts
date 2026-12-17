import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../../BasePage";

const CONFIGURATION_PATH = "admin/configuration/pre-order/settings";

const FIELD_NAME = {
    enable: "pre-order[settings][general][enable_pre_order]",
    type: "pre-order[settings][general][pre_order_type]",
    percent: "pre-order[settings][general][percent]",
    maxQty: "pre-order[settings][general][max_qty]",
    acceptUntil: "pre-order[settings][general][accept_until]",
    autoCancelDays: "pre-order[settings][general][auto_cancel_days]",
} as const;

export type PreOrderLimits = {
    maxQty: string;
    acceptUntil: string;
    autoCancelDays: string;
};

export type PreOrderPaymentType = "partial" | "complete";

export class PreOrderConfigurationPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<void> {
        await this.visit(CONFIGURATION_PATH);
        await expect(this.typeTrigger).toBeVisible();
    }

    private get enableCheckbox(): Locator {
        return this.page.locator(
            `input[type="checkbox"][name="${FIELD_NAME.enable}"]`,
        );
    }

    private get enableToggle(): Locator {
        return this.page.locator(
            `label:has(input[type="checkbox"][name="${FIELD_NAME.enable}"])`,
        );
    }

    private get typeSelect(): Locator {
        return this.page.locator(
            `input[type="hidden"][name="${FIELD_NAME.type}"]`,
        );
    }

    private get typeTrigger(): Locator {
        return this.page.locator(
            `[role="combobox"][name="${FIELD_NAME.type}"]`,
        );
    }

    private typeChoice(type: PreOrderPaymentType): Locator {
        return this.page.locator(
            `[role="listbox"][id="${FIELD_NAME.type}-options"] [role="option"][data-value="${type}"]`,
        );
    }

    private get percentInput(): Locator {
        return this.page.locator(`input[name="${FIELD_NAME.percent}"]`);
    }

    private get maxQtyInput(): Locator {
        return this.page.locator(`input[name="${FIELD_NAME.maxQty}"]`);
    }

    private get acceptUntilInput(): Locator {
        return this.page.locator(`input[name="${FIELD_NAME.acceptUntil}"]`);
    }

    private get autoCancelDaysInput(): Locator {
        return this.page.locator(`input[name="${FIELD_NAME.autoCancelDays}"]`);
    }

    private get saveButton(): Locator {
        return this.page.locator(
            'button[type="submit"].primary-button:visible',
        );
    }

    async enableWithCompletePayment(): Promise<void> {
        await this.open();
        await this.setEnabled(true);
        await this.selectType("complete");
        await this.saveAndExpectSuccess();
    }

    async enableWithPartialPayment(percent: string): Promise<void> {
        await this.open();
        await this.setEnabled(true);
        await this.selectType("partial");
        await this.percentInput.fill(percent);
        await this.saveAndExpectSuccess();
    }

    async disable(): Promise<void> {
        await this.open();
        await this.setEnabled(false);
        await this.saveAndExpectSuccess();
    }

    async expectEnabled(enabled: boolean): Promise<void> {
        await this.open();
        await expect(this.enableCheckbox).toBeChecked({ checked: enabled });
    }

    async expectPaymentType(type: PreOrderPaymentType): Promise<void> {
        await expect(this.typeSelect).toHaveValue(type);
    }

    async expectPercent(percent: string): Promise<void> {
        await expect(this.percentInput).toHaveValue(percent);
    }

    private async setEnabled(enabled: boolean): Promise<void> {
        if ((await this.enableCheckbox.isChecked()) !== enabled) {
            await this.enableToggle.click();
        }

        await expect(this.enableCheckbox).toBeChecked({ checked: enabled });
    }

    private async selectType(type: PreOrderPaymentType): Promise<void> {
        if ((await this.typeSelect.inputValue()) !== type) {
            await this.typeTrigger.click();
            await this.typeChoice(type).click();
        }

        await expect(this.typeSelect).toHaveValue(type);
    }

    async setLimits(limits: PreOrderLimits): Promise<void> {
        await this.open();
        await this.maxQtyInput.fill(limits.maxQty);
        await this.acceptUntilInput.fill(limits.acceptUntil);
        await this.autoCancelDaysInput.fill(limits.autoCancelDays);
        await this.saveAndExpectSuccess();
    }

    async clearLimits(): Promise<void> {
        await this.setLimits({
            maxQty: "",
            acceptUntil: "",
            autoCancelDays: "",
        });
    }

    async expectLimits(limits: PreOrderLimits): Promise<void> {
        await this.open();
        await expect(this.maxQtyInput).toHaveValue(limits.maxQty);
        await expect(this.acceptUntilInput).toHaveValue(limits.acceptUntil);
        await expect(this.autoCancelDaysInput).toHaveValue(
            limits.autoCancelDays,
        );
    }

    async expectAcceptUntilHint(hint: string): Promise<void> {
        await this.open();
        await expect(this.acceptUntilInput).toHaveAttribute(
            "placeholder",
            hint,
        );
    }

    private async saveAndExpectSuccess(): Promise<void> {
        const saved = this.page.waitForResponse(
            (response) =>
                response.request().method() === "POST" &&
                response.url().includes("admin/configuration"),
        );

        await this.saveButton.click();

        expect((await saved).status()).toBeLessThan(400);

        await this.page.waitForLoadState("load");
    }
}
