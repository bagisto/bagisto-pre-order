import { expect, type Locator, type Page } from "@playwright/test";
import { BasePage } from "../../BasePage";

export type CustomerCredentials = {
    firstName: string;
    lastName: string;
    email: string;
    password: string;
};

export class CustomerAccountPage extends BasePage {
    constructor(page: Page) {
        super(page);
    }

    async register(customer: CustomerCredentials): Promise<void> {
        await this.visit("customer/register");

        await this.page
            .locator('input[name="first_name"]')
            .fill(customer.firstName);
        await this.page
            .locator('input[name="last_name"]')
            .fill(customer.lastName);
        await this.page.locator('input[name="email"]').fill(customer.email);
        await this.page
            .locator('input[name="password"]')
            .fill(customer.password);
        await this.page
            .locator('input[name="password_confirmation"]')
            .fill(customer.password);

        await this.submitButton.click();
    }

    async login(email: string, password: string): Promise<void> {
        await this.visit("customer/login");

        await this.page.locator('input[name="email"]').fill(email);
        await this.page.locator('input[name="password"]').fill(password);

        await this.submitButton.click();
        await expect(this.page).toHaveURL(/\/customer\/account\/profile|\/$/);
    }

    private get submitButton(): Locator {
        return this.page.locator('button[type="submit"]:visible').first();
    }
}
