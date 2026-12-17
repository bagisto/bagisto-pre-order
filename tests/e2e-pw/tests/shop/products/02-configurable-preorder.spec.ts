import { test } from "../../../fixtures/test";
import { ProductPage } from "../../../pages/shop/products/ProductPage";
import { readPreorderProducts } from "../../../utils/preorderProducts";

test.describe("Shop — products › configurable preorder", () => {
    test("selects variant, shows preorder button and adds to cart", async ({
        page,
    }) => {
        const { configurableUrlKey } = readPreorderProducts();

        test.skip(
            !configurableUrlKey,
            "configurable preorder product was not created by the admin flow",
        );

        const productPage = new ProductPage(page);

        await productPage.openByUrlKey(configurableUrlKey as string);
        await productPage.selectFirstAvailableVariant();
        await productPage.expectPreorderButtonVisible();
        await productPage.placePreorderAndExpectAddedToCart();
    });
});
