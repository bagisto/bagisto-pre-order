const usedSkus = new Set<string>();

function randomSuffix(): number {
    return Math.floor(1000 + Math.random() * 9000);
}

export function generateSku(prefix = "PRE"): string {
    let sku: string;

    do {
        sku = `${prefix}${randomSuffix()}`;
    } while (usedSkus.has(sku));

    usedSkus.add(sku);

    return sku;
}

export function generateProductName(kind: string): string {
    return `Preorder ${kind} ${randomSuffix()}`;
}

export function generateEmail(): string {
    return `preorder.buyer.${randomSuffix()}${randomSuffix()}@example.com`;
}

export function toUrlKey(value: string): string {
    return value
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, "-")
        .replace(/^-+|-+$/g, "");
}
