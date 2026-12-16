import { test } from "../../../fixtures/test";
import { CartPage } from "../../../pages/shop/checkout/CartPage";
import { ProductPage } from "../../../pages/shop/products/ProductPage";
import { readPreorderProducts } from "../../../utils/preorderProducts";

test.describe("Shop — cart › pre-order notice", () => {
    test("tells the customer the cart holds a pre-order", async ({ page }) => {
        const { simpleUrlKey } = readPreorderProducts();

        test.skip(
            !simpleUrlKey,
            "simple preorder product was not created by the admin flow",
        );

        const productPage = new ProductPage(page);
        await productPage.openByUrlKey(simpleUrlKey as string);
        await productPage.placePreorderAndExpectAddedToCart();

        const cart = new CartPage(page);
        await cart.open();
        await cart.expectPreOrderNotice();
        await cart.expectNoticeText("Preorder");
    });
});
