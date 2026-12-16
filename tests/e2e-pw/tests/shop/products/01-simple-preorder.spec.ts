import { test } from "../../../fixtures/test";
import { ProductPage } from "../../../pages/shop/products/ProductPage";
import { readPreorderProducts } from "../../../utils/preorderProducts";

test.describe("Shop — products › simple preorder", () => {
    test("shows preorder button and adds to cart", async ({ page }) => {
        const { simpleUrlKey } = readPreorderProducts();

        test.skip(
            !simpleUrlKey,
            "simple preorder product was not created by the admin flow",
        );

        const productPage = new ProductPage(page);

        await productPage.openByUrlKey(simpleUrlKey as string);
        await productPage.expectPreorderButtonVisible();
        await productPage.placePreorderAndExpectAddedToCart();
    });
});
