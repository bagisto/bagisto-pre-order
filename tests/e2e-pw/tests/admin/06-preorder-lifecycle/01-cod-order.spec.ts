import { test } from "../../../fixtures/test";
import { CustomerAccountPage } from "../../../pages/shop/customers/CustomerAccountPage";
import { ProductPage } from "../../../pages/shop/products/ProductPage";
import { CheckoutPage } from "../../../pages/shop/checkout/CheckoutPage";
import { PreOrdersPage } from "../../../pages/admin/pre-orders/PreOrdersPage";
import { generateEmail } from "../../../utils/faker";
import {
    readPreorderProducts,
    savePreorderProducts,
} from "../../../utils/preorderProducts";

test.describe("Admin — pre-order lifecycle › cash on delivery", () => {
    test("place preorder order and verify it in the datagrid", async ({
        browser,
        env,
        adminContext,
    }) => {
        const { simpleUrlKey } = readPreorderProducts();

        test.skip(
            !simpleUrlKey,
            "simple preorder product was not created by the admin flow",
        );

        const customer = {
            firstName: "Preorder",
            lastName: "Buyer",
            email: generateEmail(),
            password: "password123",
        };

        const storefrontContext = await browser.newContext({
            baseURL: `${env.baseUrl}/`,
        });

        try {
            const storefrontPage = await storefrontContext.newPage();

            const account = new CustomerAccountPage(storefrontPage);
            await account.register(customer);
            await account.login(customer.email, customer.password);

            const productPage = new ProductPage(storefrontPage);
            await productPage.openByUrlKey(simpleUrlKey as string);
            await productPage.placePreorderAndExpectAddedToCart();

            const checkout = new CheckoutPage(storefrontPage);
            await checkout.completeCashOnDeliveryOrder({
                firstName: customer.firstName,
                lastName: customer.lastName,
                email: customer.email,
                street: "221B Baker Street",
                city: "New York",
                countryCode: "US",
                stateCode: "NY",
                postcode: "10001",
                phone: "5551234567",
            });
        } finally {
            await storefrontContext.close();
        }

        const preOrders = new PreOrdersPage(
            await (await adminContext()).newPage(),
        );
        await preOrders.openAndWaitForDatagrid();
        await preOrders.expectRowWithText(customer.email);

        savePreorderProducts({
            orderId: await preOrders.orderIdOfRowWith(customer.email),
            customerEmail: customer.email,
            customerPassword: customer.password,
        });
    });
});
