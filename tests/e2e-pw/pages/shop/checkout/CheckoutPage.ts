import {
    expect,
    type Locator,
    type Page,
    type Response,
} from "@playwright/test";
import { BasePage } from "../../BasePage";

export type CheckoutAddress = {
    firstName: string;
    lastName: string;
    email: string;
    street: string;
    city: string;
    countryCode: string;
    stateCode: string;
    postcode: string;
    phone: string;
};

export class CheckoutPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async open(): Promise<void> {
        await this.visit("checkout/onepage");
    }

    private get emailInput(): Locator {
        return this.page.getByPlaceholder("email@example.com");
    }

    private get firstNameInput(): Locator {
        return this.page.locator('input[name="billing.first_name"]');
    }

    private get lastNameInput(): Locator {
        return this.page.locator('input[name="billing.last_name"]');
    }

    private get streetInput(): Locator {
        return this.page.locator('input[name="billing.address.[0]"]');
    }

    private get countrySelect(): Locator {
        return this.page.locator('select[name="billing.country"]');
    }

    private get stateSelect(): Locator {
        return this.page.locator('select[name="billing.state"]');
    }

    private get cityInput(): Locator {
        return this.page.locator('input[name="billing.city"]');
    }

    private get postcodeInput(): Locator {
        return this.page.locator('input[name="billing.postcode"]');
    }

    private get phoneInput(): Locator {
        return this.page.locator('input[name="billing.phone"]');
    }

    private get saveAddressButton(): Locator {
        return this.page
            .getByRole("button", { name: "Save", exact: true })
            .first();
    }

    private get proceedButton(): Locator {
        return this.page.getByRole("button", { name: "Proceed" }).first();
    }

    private get freeShippingRadio(): Locator {
        return this.page.locator("#free_free");
    }

    private get freeShippingLabel(): Locator {
        return this.page.locator('label[for="free_free"]').last();
    }

    private get cashOnDeliveryRadio(): Locator {
        return this.page.locator("#cashondelivery");
    }

    private get cashOnDeliveryLabel(): Locator {
        return this.page.locator('label[for="cashondelivery"]').last();
    }

    private get placeOrderButton(): Locator {
        return this.page.getByRole("button", { name: "Place Order" });
    }

    private get orderPlacedHeading(): Locator {
        return this.page.getByText(/Thank you|thanks/i).first();
    }

    async completeCashOnDeliveryOrder(address: CheckoutAddress): Promise<void> {
        await this.open();
        await this.fillAddress(address);
        await this.saveAddressButton.click();

        await this.proceedButton.waitFor({ state: "visible" });
        await this.proceedButton.click();

        await this.selectShippingMethod();
        await this.selectPaymentMethod();

        await this.placeOrderButton.click();

        await expect(this.page).toHaveURL(/checkout\/onepage\/success/, {
            timeout: 30000,
        });
        await expect(this.orderPlacedHeading).toBeVisible();
    }

    private async selectShippingMethod(): Promise<void> {
        await this.freeShippingLabel.waitFor({ state: "visible" });

        const stored = this.waitForCheckoutPost("shipping-methods");

        await this.freeShippingLabel.click();
        await expect(this.freeShippingRadio).toBeChecked();

        await stored;
    }

    private async selectPaymentMethod(): Promise<void> {
        await this.cashOnDeliveryLabel.waitFor({ state: "visible" });

        const stored = this.waitForCheckoutPost("payment-methods");

        await this.cashOnDeliveryLabel.click();
        await expect(this.cashOnDeliveryRadio).toBeChecked();

        await stored;
    }

    private waitForCheckoutPost(endpoint: string): Promise<Response> {
        return this.page.waitForResponse(
            (response) =>
                response.url().includes(`/checkout/onepage/${endpoint}`) &&
                response.request().method() === "POST" &&
                response.ok(),
        );
    }

    private async fillAddress(address: CheckoutAddress): Promise<void> {
        await this.firstNameInput.fill(address.firstName);
        await this.lastNameInput.fill(address.lastName);

        if (await this.emailInput.count()) {
            await this.emailInput.first().fill(address.email);
        }

        await this.streetInput.fill(address.street);
        await this.cityInput.fill(address.city);
        await this.postcodeInput.fill(address.postcode);
        await this.phoneInput.fill(address.phone);

        await this.countrySelect.selectOption(address.countryCode);
        await expect
            .poll(async () => this.stateSelect.locator("option").count())
            .toBeGreaterThan(2);
        await this.stateSelect.selectOption({ index: 1 });
    }
}
