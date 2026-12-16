import { test } from "../../../fixtures/test";
import { PreOrdersPage } from "../../../pages/admin/pre-orders/PreOrdersPage";

test.describe("Admin — pre-order lifecycle › datagrid", () => {
    test("renders a creation date on the pre-order placed by this run", async ({
        adminContext,
    }) => {
        const preOrders = new PreOrdersPage(
            await (await adminContext()).newPage(),
        );

        await preOrders.openAndWaitForDatagrid();
        await preOrders.expectDatedRow();
    });
});
