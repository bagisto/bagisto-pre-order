import fs from "fs";
import { ensureStateDir, PREORDER_PRODUCTS_STATE_PATH } from "./paths";

export type PreorderProducts = {
    simpleUrlKey?: string;
    configurableUrlKey?: string;
    orderId?: string;
    customerEmail?: string;
    customerPassword?: string;
};

export function readPreorderProducts(): PreorderProducts {
    if (!fs.existsSync(PREORDER_PRODUCTS_STATE_PATH)) {
        return {};
    }

    return JSON.parse(
        fs.readFileSync(PREORDER_PRODUCTS_STATE_PATH, "utf-8"),
    ) as PreorderProducts;
}

export function savePreorderProducts(products: PreorderProducts): void {
    ensureStateDir();

    const merged = { ...readPreorderProducts(), ...products };

    fs.writeFileSync(
        PREORDER_PRODUCTS_STATE_PATH,
        JSON.stringify(merged, null, 4),
    );
}
