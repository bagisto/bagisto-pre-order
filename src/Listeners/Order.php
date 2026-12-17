<?php

namespace Webkul\PreOrder\Listeners;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Webkul\PreOrder\Contracts\PreOrderItem;
use Webkul\PreOrder\Mail\PreOrderConfirmation;
use Webkul\PreOrder\Mail\ProductInStockNotification;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;

class Order
{
    /**
     * @var int
     */
    public const ZERO = 0;

    /**
     * @var int
     */
    public const ONE = 1;

    /**
     * Create a new Order event listener instance.
     *
     * @return void
     */
    public function __construct(
        protected PreOrderItemRepository $preOrderItemRepository,
    ) {}

    /**
     * After sales order creation, add entry to pre_order_items order table.
     *
     * @param  mixed  $order
     * @return void
     */
    public function afterPlaceOrder($order)
    {
        foreach ($order->items()->get() as $item) {
            if (isset($item->additional['pre_order_payment'])) {
                $preOrderItem = $this->preOrderItemRepository->findOneByField('order_item_id', $item->additional['order_item_id']);

                if (! $preOrderItem) {
                    continue;
                }

                $this->preOrderItemRepository->update([
                    'status' => PreOrderItem::STATUS_PROCESSING,
                    'payment_order_item_id' => $item->id,
                ], $preOrderItem->id);
            } else {
                /**
                 * The flag lives on the ordered product, the stock on the variant that was
                 * actually chosen. Either row can be missing if a product was deleted between
                 * the order being placed and this listener running.
                 */
                $stockProduct = $item->type == 'configurable'
                    ? $item->child?->product
                    : $item->product;

                if (
                    ! $item->product
                    || ! $stockProduct
                    || $stockProduct->getTypeInstance()->totalQuantity() > self::ZERO
                    || ! $item->product->allow_preorder
                ) {
                    continue;
                }

                if (core()->getConfigData('pre-order.settings.general.pre_order_type') == PreOrderItem::TYPE_PARTIAL) {
                    $preOrderType = PreOrderItem::TYPE_PARTIAL;

                    if (is_null(core()->getConfigData('pre-order.settings.general.percent'))) {
                        $preOrderPercentage = self::ZERO;
                    } else {
                        $preOrderPercentage = core()->getConfigData('pre-order.settings.general.percent');
                    }
                } else {
                    $preOrderType = PreOrderItem::TYPE_COMPLETE;

                    $preOrderPercentage = 100;
                }

                $productPrice = $stockProduct->getTypeInstance()->getMinimalPrice();

                $preOrderItem = $this->preOrderItemRepository->create([
                    'preorder_type' => $preOrderType,
                    'preorder_percent' => $preOrderPercentage,
                    'status' => PreOrderItem::STATUS_PENDING,
                    'paid_amount' => $item->total,
                    'base_paid_amount' => $item->base_total,
                    'base_remaining_amount' => ($productPrice * $item->qty_ordered) - $item->base_total,
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'token' => Str::random(32),
                ]);

                $this->sendConfirmation($preOrderItem);
            }
        }
    }

    /**
     * Confirm the pre-order to the customer.
     *
     * Failures are reported rather than thrown: a mail server problem must not roll back an
     * order that has already been placed and paid for.
     *
     * @param  mixed  $preOrderItem
     * @return void
     */
    protected function sendConfirmation($preOrderItem)
    {
        try {
            Mail::send(new PreOrderConfirmation($preOrderItem));
        } catch (\Exception $e) {
            report($e);
        }
    }

    /**
     * After order get canceled, pre-ordered repository should be update.
     *
     * @param  mixed  $order
     * @return void
     */
    public function afterCancelOrder($order)
    {
        /**
         * Keyed off the pre-order row itself rather than the product's current
         * `allow_preorder` flag: turning pre-ordering off for a product later must not leave
         * the pre-orders of a cancelled order sitting in the grid as if they were still live.
         */
        foreach ($order->items()->get() as $item) {
            $preOrderItem = $this->preOrderItemRepository->findOneByField('order_item_id', $item->id);

            if (! $preOrderItem) {
                continue;
            }

            $this->preOrderItemRepository->update([
                'status' => PreOrderItem::STATUS_CANCELED,
            ], $preOrderItem->id);
        }
    }

    /**
     * Move the product's pending pre-orders to processing once it is back in stock.
     *
     * Kept separate from the notification listener because that one is registered only
     * when automatic mail is enabled, while the status must track stock either way.
     *
     * The quantity comes from the repository, not from the product's index: core refreshes
     * that index in a queued job fired from this very event, so it is still stale here.
     *
     * @param  mixed  $product
     * @return void
     */
    public function stockArrived($product)
    {
        if ($this->preOrderItemRepository->getSaleableQuantity($product) <= self::ZERO) {
            return;
        }

        foreach ($this->preOrderItemRepository->getPendingItemsByProduct($product) as $preOrderItem) {
            $this->preOrderItemRepository->update([
                'status' => PreOrderItem::STATUS_PROCESSING,
            ], $preOrderItem->id);
        }
    }

    /**
     * To get notifiable Orders Ids.
     *
     * @param  mixed  $product
     * @return void
     */
    public function stockNotifyCustomer($product)
    {
        if (! core()->getConfigData('pre-order.settings.general.enable_auto_mail')) {
            return;
        }

        if ($this->preOrderItemRepository->getSaleableQuantity($product) <= self::ZERO) {
            return;
        }

        /**
         * Resolved in a single repository query. Walking every pre-order row and loading
         * its order item individually ran an unbounded number of queries on every product
         * save.
         */
        $preOrderItems = $this->preOrderItemRepository->getNotifiableItemsByProduct($product);

        if ($preOrderItems->isNotEmpty()) {
            $this->stockNotifyMailToCustomers($preOrderItems);
        }
    }

    /**
     * To mail customers about in stock item.
     *
     * @param  mixed  $preOrderItems
     * @return void
     */
    public function stockNotifyMailToCustomers($preOrderItems)
    {
        /**
         * Notified per pre-order item rather than per order, so every pre-ordered item of
         * a multi-item order is covered instead of only the first one.
         */
        foreach ($preOrderItems as $preOrderItem) {
            try {
                Mail::send(new ProductInStockNotification($preOrderItem));

                $this->preOrderItemRepository->update([
                    'email_sent' => self::ONE,
                    'notified_at' => now(),
                ], $preOrderItem->id);
            } catch (\Exception $e) {
                report($e);
            }
        }
    }
}
