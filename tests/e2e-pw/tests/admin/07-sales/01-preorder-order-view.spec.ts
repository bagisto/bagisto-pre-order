import { test } from "../../../fixtures/test";
import { OrderViewPage } from "../../../pages/admin/sales/OrderViewPage";
import { readPreorderProducts } from "../../../utils/preorderProducts";

test.describe("Admin — sales › orders › pre-order details", () => {
    test("states both orders a pre-order is paid across", async ({
        adminContext,
    }) => {
        const { orderId } = readPreorderProducts();

        test.skip(!orderId, "no pre-order order was placed by the admin flow");

        const orderView = new OrderViewPage(
            await (await adminContext()).newPage(),
        );

        await orderView.openById(orderId as string);
        await orderView.expectPreOrderPanel(
            "Preorder Information",
            "Partial Payment",
            "Reservation",
            "Balance",
        );
        await orderView.expectReservationMarkedAsThisOrder(orderId as string);
        await orderView.expectBalanceNotRaised();
    });

    test("reports the reservation as pending until the deposit is invoiced", async ({
        adminContext,
    }) => {
        const { orderId } = readPreorderProducts();

        test.skip(!orderId, "no pre-order order was placed by the admin flow");

        const orderView = new OrderViewPage(
            await (await adminContext()).newPage(),
        );

        await orderView.openById(orderId as string);
        await orderView.expectStatus("Pending");
    });

    test("does not offer a shipment for a pre-order", async ({
        adminContext,
    }) => {
        const { orderId } = readPreorderProducts();

        test.skip(!orderId, "no pre-order order was placed by the admin flow");

        const orderView = new OrderViewPage(
            await (await adminContext()).newPage(),
        );

        await orderView.openById(orderId as string);
        await orderView.expectNotShippable();
    });
});
