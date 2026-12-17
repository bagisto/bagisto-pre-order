import { test } from "../../../../fixtures/test";
import { ProductCreatePage } from "../../../../pages/admin/catalog/products/ProductCreatePage";
import {
    generateProductName,
    generateSku,
    toUrlKey,
} from "../../../../utils/faker";
import { savePreorderProducts } from "../../../../utils/preorderProducts";

test.describe("Admin — catalog › products › create", () => {
    test("create simple preorder product", async ({ page }) => {
        const sku = generateSku("PRES");
        const seed = {
            sku,
            name: generateProductName("Simple"),
            urlKey: toUrlKey(sku),
            price: "100",
            weight: "1",
        };

        const productCreatePage = new ProductCreatePage(page);

        await productCreatePage.createSimplePreorderProduct(seed);

        savePreorderProducts({ simpleUrlKey: seed.urlKey });
    });

    test("create configurable preorder product", async ({ page }) => {
        const sku = generateSku("PREC");
        const seed = {
            sku,
            name: generateProductName("Configurable"),
            urlKey: toUrlKey(sku),
        };

        const productCreatePage = new ProductCreatePage(page);

        await productCreatePage.createConfigurablePreorderProduct(seed);

        savePreorderProducts({ configurableUrlKey: seed.urlKey });
    });
});
