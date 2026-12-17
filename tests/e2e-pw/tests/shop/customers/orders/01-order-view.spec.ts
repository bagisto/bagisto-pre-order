import { test } from "../../../../fixtures/test";
import { CustomerAccountPage } from "../../../../pages/shop/customers/CustomerAccountPage";
import { OrderViewPage } from "../../../../pages/shop/customers/orders/OrderViewPage";
import { readPreorderProducts } from "../../../../utils/preorderProducts";

test.describe("Shop — customers › orders › pre-order details", () => {
    test("names both orders a pre-order is paid across", async ({ page }) => {
        const { orderId, customerEmail, customerPassword } =
            readPreorderProducts();

        test.skip(
            !orderId || !customerEmail || !customerPassword,
            "no pre-order order was placed by the admin flow",
        );

        await new CustomerAccountPage(page).login(
            customerEmail as string,
            customerPassword as string,
        );

        const orderView = new OrderViewPage(page);

        await orderView.openById(orderId as string);
        await orderView.expectPreOrderBanner();
        await orderView.expectRelation(orderId as string);
        await orderView.expectRelationOnBothLayouts();
    });

    test("owes the balance in a column of its own", async ({ page }) => {
        const { orderId, customerEmail, customerPassword } =
            readPreorderProducts();

        test.skip(
            !orderId || !customerEmail || !customerPassword,
            "no pre-order order was placed by the admin flow",
        );

        await new CustomerAccountPage(page).login(
            customerEmail as string,
            customerPassword as string,
        );

        const orderView = new OrderViewPage(page);

        await orderView.openById(orderId as string);
        await orderView.expectRemainingColumn();
    });

    test("offers nothing to pay until the deposit is invoiced", async ({
        page,
    }) => {
        const { orderId, customerEmail, customerPassword } =
            readPreorderProducts();

        test.skip(
            !orderId || !customerEmail || !customerPassword,
            "no pre-order order was placed by the admin flow",
        );

        await new CustomerAccountPage(page).login(
            customerEmail as string,
            customerPassword as string,
        );

        const orderView = new OrderViewPage(page);

        await orderView.openById(orderId as string);
        await orderView.expectNoPaymentAction();
    });
});
