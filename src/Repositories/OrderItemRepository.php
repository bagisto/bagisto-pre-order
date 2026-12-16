<?php

namespace Webkul\PreOrder\Repositories;

use Webkul\PreOrder\Helpers\Product as PreOrderProduct;
use Webkul\Sales\Contracts\OrderItem;
use Webkul\Sales\Repositories\OrderItemRepository as BaseOrderItemRepository;

class OrderItemRepository extends BaseOrderItemRepository
{
    /**
     * Manage inventory, reserving a pre-ordered item without the stock guard.
     */
    public function manageInventory(OrderItem $orderItem): void
    {
        if (! $this->isPreOrderItem($orderItem)) {
            parent::manageInventory($orderItem);

            return;
        }

        foreach ($this->stockItems($orderItem) as $item) {
            $this->reserveInventory($orderItem, $item);
        }
    }

    /**
     * Whether the order item is placed as a pre-order of an out of stock product.
     */
    protected function isPreOrderItem(OrderItem $orderItem): bool
    {
        if (
            ! $orderItem->product
            || ! empty($orderItem->additional['pre_order_payment'])
        ) {
            return false;
        }

        $stockProduct = $orderItem->getTypeInstance()->isComposite()
            ? $orderItem->children->first()?->product
            : $orderItem->product;

        return app(PreOrderProduct::class)->isPreOrderable($orderItem->product, $stockProduct);
    }

    /**
     * The order items whose product keeps stock.
     */
    protected function stockItems(OrderItem $orderItem): array
    {
        $items = $orderItem->getTypeInstance()->isComposite()
            ? $orderItem->children->all()
            : [$orderItem];

        return array_filter($items, fn ($item) => $item->product?->manage_stock);
    }

    /**
     * Add the ordered quantity to the product's ordered inventory of the order channel.
     */
    protected function reserveInventory(OrderItem $orderItem, OrderItem $item): void
    {
        if (! $item->product->inventories->count()) {
            return;
        }

        $qty = ! empty($item->qty_ordered)
            ? $item->qty_ordered
            : ($item->parent?->qty_ordered ?? 1);

        $orderedInventory = $item->product->ordered_inventories()
            ->where('channel_id', $orderItem->order->channel_id)
            ->lockForUpdate()
            ->first();

        if ($orderedInventory) {
            $orderedInventory->increment('qty', $qty);

            return;
        }

        $item->product->ordered_inventories()->create([
            'qty' => $qty,
            'product_id' => $item->product_id,
            'channel_id' => $orderItem->order->channel_id,
        ]);
    }
}
