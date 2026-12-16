<?php

namespace Webkul\PreOrder\Repositories;

use Illuminate\Container\Container;
use Illuminate\Support\Collection;
use Webkul\Core\Eloquent\Repository;
use Webkul\PreOrder\Contracts\PreOrderItem;
use Webkul\Product\Models\Product;
use Webkul\Sales\Repositories\OrderItemRepository;

class PreOrderItemRepository extends Repository
{
    /**
     * Active inventory source ids of the current channel, resolved once per request.
     *
     * @var Collection|null
     */
    protected $channelInventorySourceIds;

    /**
     * Create a new repository instance.
     *
     * @return void
     */
    public function __construct(
        protected OrderItemRepository $orderItemRepository,
        Container $container,
    ) {
        parent::__construct($container);
    }

    /**
     * Specify Model class name.
     *
     * @return mixed
     */
    public function model()
    {
        return PreOrderItem::class;
    }

    /**
     * Check if order have pre-order items.
     *
     * @param  int  $orderId
     * @return int
     */
    public function havePreOrderItems($orderId)
    {
        return $this->resetScope()->scopeQuery(function ($query) use ($orderId) {
            return $query->where('pre_order_items.order_id', $orderId);
        })->count();
    }

    /**
     * Check if pre-order can be complete.
     *
     * @param  OrderItem  $orderItem
     * @return array|bool
     */
    public function canBeComplete($orderItem)
    {
        $this->resetScope();

        $preOrderItem = $this->findOneByField('order_item_id', $orderItem->id);

        if (
            ! $preOrderItem
            || $preOrderItem->status == 'completed'
        ) {
            return false;
        }

        if ($orderItem->type == 'configurable') {
            $isInStock = $orderItem->child->product && $this->getProductTotalQuantity($orderItem->child->product) >= $orderItem->qty_ordered ? true : false;
        } else {
            $isInStock = $orderItem->product && $this->getProductTotalQuantity($orderItem->product) >= $orderItem->qty_ordered ? true : false;
        }

        $condition = $orderItem->qty_invoiced == $orderItem->qty_ordered ? true : false;

        $result = [
            'isInStock' => $isInStock,
            'condition' => $condition,
        ];

        return $result;
    }

    /**
     * Check if the customer can be notified for a pre-order item.
     *
     * @param  int  $preOrderId
     * @return array|bool
     */
    public function canNotifyAble($preOrderId)
    {
        $this->resetScope();

        $preOrderItem = $this->findOneByField('id', $preOrderId);

        if (! $preOrderItem) {
            return false;
        }

        $orderItem = $this->orderItemRepository->where('id', $preOrderItem->order_item_id)->first();

        if (
            ! $orderItem
            || $orderItem->status == 'completed'
        ) {
            return false;
        }

        if ($orderItem->type == 'configurable') {
            $isInStock = $orderItem->child->product && $this->getProductTotalQuantity($orderItem->child->product) >= $orderItem->qty_ordered ? true : false;
        } else {
            $isInStock = $orderItem->product && $this->getProductTotalQuantity($orderItem->product) >= $orderItem->qty_ordered ? true : false;
        }

        $condition = $orderItem->qty_invoiced == $orderItem->qty_ordered ? true : false;

        $result = [
            'isInStock' => $isInStock,
            'condition' => $condition,
        ];

        return $result;
    }

    /**
     * Get the pre-order items of a product whose customers still need to be notified.
     *
     * @param  Product  $product
     * @return Collection
     */
    public function getNotifiableItemsByProduct($product)
    {
        return $this->resetScope()->scopeQuery(function ($query) use ($product) {
            return $query->select('pre_order_items.*')
                ->join('order_items', 'pre_order_items.order_item_id', '=', 'order_items.id')
                ->where('pre_order_items.email_sent', 0)
                ->where(fn ($query) => $this->whereOrderItemSells($query, $product))
                ->whereIn('pre_order_items.status', [
                    PreOrderItem::STATUS_PENDING,
                    PreOrderItem::STATUS_PROCESSING,
                ])
                ->where(function ($query) {
                    $query->where('pre_order_items.base_remaining_amount', '<=', 0)
                        ->orWhereColumn('order_items.qty_invoiced', '>=', 'order_items.qty_ordered');
                });
        })->with('order')->get();
    }

    /**
     * Match the order item that sold this product, whether directly or through a variant.
     *
     * A pre-order of a configurable is recorded against the parent order item, while the
     * stock -- and therefore the product the restock event carries -- belongs to the chosen
     * variant, which hangs off that item as a child row. Matching the parent alone meant a
     * configurable restocked from the variant's inventory screen never moved out of
     * `pending` and never notified its customer.
     *
     * @param  Product  $product
     */
    protected function whereOrderItemSells($query, $product)
    {
        return $query->where('order_items.product_id', $product->id)
            ->orWhereExists(function ($query) use ($product) {
                $query->selectRaw('1')
                    ->from('order_items as variant_items')
                    ->whereColumn('variant_items.parent_id', 'order_items.id')
                    ->where('variant_items.product_id', $product->id);
            });
    }

    /**
     * Pre-orders whose item is back in stock but whose balance is still unpaid.
     *
     * Only rows that already received the in-stock mail are considered, and only once that
     * mail is at least `$days` old, so the reminder never lands the same day.
     *
     * @return Collection
     */
    public function getRemindableItems(int $days = 3)
    {
        return $this->resetScope()->scopeQuery(function ($query) use ($days) {
            return $query->select('pre_order_items.*')
                ->join('order_items', 'pre_order_items.order_item_id', '=', 'order_items.id')
                ->where('pre_order_items.email_sent', 1)
                ->whereNull('pre_order_items.payment_order_item_id')
                ->where('pre_order_items.base_remaining_amount', '>', 0)
                ->whereIn('pre_order_items.status', [
                    PreOrderItem::STATUS_PENDING,
                    PreOrderItem::STATUS_PROCESSING,
                ])
                ->where(function ($query) use ($days) {
                    $query->whereNull('pre_order_items.updated_at')
                        ->orWhere('pre_order_items.updated_at', '<=', now()->subDays($days));
                });
        })->with(['order', 'order_item'])->get()
            ->filter(function ($preOrderItem) {
                $orderItem = $preOrderItem->order_item;

                if (! $orderItem) {
                    return false;
                }

                $product = $orderItem->type == 'configurable' && $orderItem->child
                    ? $orderItem->child->product
                    : $orderItem->product;

                return $product
                    && $this->getProductTotalQuantity($product) >= $orderItem->qty_ordered;
            })
            ->values();
    }

    /**
     * Pre-orders whose balance has been outstanding for longer than the configured window.
     *
     * Built on the same conditions as the reminder, so only pre-orders the customer could
     * actually have paid for are considered.
     *
     * @return Collection
     */
    public function getCancellableItems(int $days)
    {
        return $this->resetScope()->scopeQuery(function ($query) use ($days) {
            return $query->select('pre_order_items.*')
                ->where('pre_order_items.email_sent', 1)
                ->whereNull('pre_order_items.payment_order_item_id')
                ->where('pre_order_items.base_remaining_amount', '>', 0)
                ->whereIn('pre_order_items.status', [
                    PreOrderItem::STATUS_PENDING,
                    PreOrderItem::STATUS_PROCESSING,
                ])
                ->whereNotNull('pre_order_items.notified_at')
                ->where('pre_order_items.notified_at', '<=', now()->subDays($days));
        })->get();
    }

    /**
     * Get the pending pre-order items of a product.
     *
     * @param  Product  $product
     * @return Collection
     */
    public function getPendingItemsByProduct($product)
    {
        return $this->resetScope()->scopeQuery(function ($query) use ($product) {
            return $query->select('pre_order_items.*')
                ->join('order_items', 'pre_order_items.order_item_id', '=', 'order_items.id')
                ->where(fn ($query) => $this->whereOrderItemSells($query, $product))
                ->where('pre_order_items.status', PreOrderItem::STATUS_PENDING);
        })->get();
    }

    /**
     * The quantity a product can actually supply right now.
     *
     * Deliberately not `getTypeInstance()->totalQuantity()`, which reads
     * `product_inventory_indices`. Bagisto rebuilds that index in a **queued job** dispatched
     * from the same `catalog.product.update.after` event this package listens to, so at the
     * moment a restock is announced the index still holds the old quantity -- usually zero,
     * which is exactly the case a pre-order cares about. Reading the inventories themselves
     * is what `canBeComplete()` and `canNotifyAble()` already do, so this keeps the whole
     * module on one source of truth.
     *
     * A configurable stocks nothing itself; its variants do.
     *
     * @param  Product  $product
     */
    public function getSaleableQuantity($product): float
    {
        if ($product->type == 'configurable') {
            return (float) $product->variants->sum(fn ($variant) => $this->getProductTotalQuantity($variant));
        }

        return (float) $this->getProductTotalQuantity($product);
    }

    /**
     * Get total quantity of product in the current channel's active inventory sources.
     *
     * @param  Product  $product
     * @return int
     */
    public function getProductTotalQuantity($product)
    {
        $total = 0;

        $channelInventorySourceIds = $this->channelInventorySourceIds ??= core()->getCurrentChannel()
            ->inventory_sources()
            ->where('status', 1)
            ->pluck('id');

        foreach ($product->inventories as $inventory) {
            if (is_numeric($channelInventorySourceIds->search($inventory->inventory_source_id))) {
                $total += $inventory->qty;
            }
        }

        return $total;
    }
}
