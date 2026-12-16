import { test } from "../../../fixtures/test";
import { PreOrdersPage } from "../../../pages/admin/pre-orders/PreOrdersPage";

test.describe("Admin — pre-orders › columns", () => {
    test("shows the grouped headers including the date", async ({ page }) => {
        const preOrders = new PreOrdersPage(page);

        await preOrders.openAndWaitForDatagrid();
        await preOrders.expectColumnHeaders(
            "Product Name",
            "Paid Amount",
            "Status",
            "Date",
        );
    });
});
