import { test } from "../../../../fixtures/test";
import { PreOrderConfigurationPage } from "../../../../pages/admin/configuration/pre-order/PreOrderConfigurationPage";
import generalSettings from "../../../../data/configuration/pre-order/settings/general.json";

test.describe("Admin — configuration › pre-order › settings", () => {
    test("enable with complete payment", async ({ page }) => {
        const configuration = new PreOrderConfigurationPage(page);

        await configuration.enableWithCompletePayment();
        await configuration.expectEnabled(true);
        await configuration.expectPaymentType("complete");
    });

    test("disable", async ({ page }) => {
        const configuration = new PreOrderConfigurationPage(page);

        await configuration.disable();
        await configuration.expectEnabled(false);
    });

    test("enable with partial payment and percent", async ({ page }) => {
        const configuration = new PreOrderConfigurationPage(page);

        await configuration.enableWithPartialPayment(generalSettings.percent);
        await configuration.expectEnabled(true);
        await configuration.expectPaymentType("partial");
        await configuration.expectPercent(generalSettings.percent);
    });
});
