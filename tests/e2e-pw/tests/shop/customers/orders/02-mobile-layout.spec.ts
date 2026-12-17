import { test } from "../../../../fixtures/test";
import { CustomerAccountPage } from "../../../../pages/shop/customers/CustomerAccountPage";
import { OrderViewPage } from "../../../../pages/shop/customers/orders/OrderViewPage";
import { readPreorderProducts } from "../../../../utils/preorderProducts";

test.describe("Shop — customers › orders › mobile layout", () => {
    test("restacks the two orders into labelled cards on a phone", async ({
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
        await orderView.expectRelationRestacksOnMobile();
        await orderView.expectNoHorizontalOverflow();
    });
});
