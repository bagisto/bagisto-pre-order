import { test } from "../../../../fixtures/test";
import { PreOrderConfigurationPage } from "../../../../pages/admin/configuration/pre-order/PreOrderConfigurationPage";

const LIMITS = {
    maxQty: "4",
    acceptUntil: "2030-12-31",
    autoCancelDays: "7",
};

test.describe("Admin — configuration › pre-order › limits", () => {
    test("saves the quantity, cut-off and auto-cancel settings", async ({
        page,
    }) => {
        const configuration = new PreOrderConfigurationPage(page);

        await configuration.setLimits(LIMITS);
        await configuration.expectLimits(LIMITS);
    });

    test("shows the expected date format on the cut-off field", async ({
        page,
    }) => {
        const configuration = new PreOrderConfigurationPage(page);

        await configuration.expectAcceptUntilHint("YYYY-MM-DD");
    });

    test("clears the settings again", async ({ page }) => {
        const configuration = new PreOrderConfigurationPage(page);

        await configuration.clearLimits();
        await configuration.expectLimits({
            maxQty: "",
            acceptUntil: "",
            autoCancelDays: "",
        });
    });
});
