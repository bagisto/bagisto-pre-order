<?php

namespace Webkul\PreOrder\Listeners;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Webkul\PreOrder\Contracts\PreOrderItem;
use Webkul\PreOrder\Mail\ProductInStockNotification;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\OrderRepository;

class Invoice
{
    /**
     * Create a new Order event listener instance.
     *
     * @return void
     */
    public function __construct(
        protected OrderRepository $orderRepository,
        protected PreOrderItemRepository $preOrderItemRepository,
    ) {}

    /**
     * After sales invoice creation, update Pre-order status.
     *
     * @param  mixed  $invoice
     * @return void
     */
    public function afterInvoice($invoice)
    {
        foreach ($invoice->items()->get() as $item) {
            if (isset($item->additional['pre_order_payment'])) {
                $preOrderItem = $this->preOrderItemRepository->findOneByField('order_item_id', $item->additional['order_item_id']);

                if (! $preOrderItem) {
                    continue;
                }

                $this->preOrderItemRepository->update([
                    'status' => PreOrderItem::STATUS_COMPLETED,
                ], $preOrderItem->id);

                $reservationOrder = $this->orderRepository->find($preOrderItem->order_id);

                if ($reservationOrder) {
                    $this->orderRepository->updateOrderStatus($reservationOrder);
                }

                $this->orderRepository->update([
                    'status' => Order::STATUS_COMPLETED,
                ], $invoice->order_id);
            } else {
                $preOrderItem = $this->preOrderItemRepository->findOneByField('order_item_id', $item->order_item_id);

                if (
                    ! $preOrderItem
                    || ! $preOrderItem->base_remaining_amount
                ) {
                    continue;
                }

                $this->preOrderItemRepository->update([
                    'status' => PreOrderItem::STATUS_PROCESSING,
                ], $preOrderItem->id);

                /**
                 * The mail tells the customer the item has arrived and invites them to pay
                 * the balance, so it may only go out once the product really is back in
                 * stock. Invoicing the first payment happens long before that, and sending
                 * it there handed the customer a link that `canBeComplete()` then refused.
                 */
                if (! $this->isBackInStock($preOrderItem)) {
                    continue;
                }

                try {
                    Mail::send(new ProductInStockNotification($preOrderItem));

                    $this->preOrderItemRepository->update(['email_sent' => 1, 'notified_at' => now()], $preOrderItem->id);
                } catch (\Exception $e) {
                    Log::error('Pre-order in-stock notification could not be sent.');

                    report($e);
                }
            }
        }
    }

    /**
     * Whether the pre-ordered product can be supplied now.
     *
     * A configurable stocks the variant that was chosen, which hangs off the ordered item as
     * a child row, so that is the row to read the quantity from.
     */
    protected function isBackInStock($preOrderItem): bool
    {
        $orderItem = $preOrderItem->order_item;

        if (! $orderItem) {
            return false;
        }

        $product = $orderItem->type == 'configurable'
            ? $orderItem->child?->product
            : $orderItem->product;

        if (! $product) {
            return false;
        }

        return $this->preOrderItemRepository->getSaleableQuantity($product) >= $orderItem->qty_ordered;
    }
}
