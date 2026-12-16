import { test, expect } from "../../../fixtures/test";
import { PreOrdersPage } from "../../../pages/admin/pre-orders/PreOrdersPage";

test.describe("Admin — pre-orders › listing", () => {
    test("listing loads and datagrid returns data", async ({ page }) => {
        const preOrders = new PreOrdersPage(page);

        const datagridStatus = await preOrders.openAndWaitForDatagrid();

        expect(datagridStatus).toBe(200);

        await preOrders.expectHeadingVisible();
        await preOrders.expectColumnVisible("Preorder Type");
    });
});
