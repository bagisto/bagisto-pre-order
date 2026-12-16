<?php

namespace Webkul\PreOrder\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Webkul\Sales\Models\Order as BaseOrder;
use Webkul\Sales\Models\OrderItemProxy;

class Order extends BaseOrder
{
    /**
     * Get the pre-order items placed with this order.
     */
    public function pre_order_items(): HasMany
    {
        return $this->hasMany(PreOrderItemProxy::modelClass(), 'order_id');
    }

    /**
     * The pre-orders whose outstanding balance this order paid off.
     *
     * A balance is checked out as an order of its own, and the pre-order points at the *item*
     * of that order, not at the order. Going through `order_items` is what lets the admin see,
     * from the balance order, which reservation it belongs to -- the customer's account page
     * has shown that link all along.
     */
    public function settled_pre_order_items(): HasManyThrough
    {
        return $this->hasManyThrough(
            PreOrderItemProxy::modelClass(),
            OrderItemProxy::modelClass(),
            'order_id',
            'payment_order_item_id',
            'id',
            'id',
        );
    }

    /**
     * An order is not shippable while one of its pre-orders is still owed for.
     *
     * The rule lives on the model rather than in a copy of the admin order view, so every
     * caller honours it -- the order page, the datagrid actions and the API alike.
     *
     * It asks whether a pre-order is still *outstanding*, not merely whether one exists:
     * blocking on existence meant a pre-order that had been paid in full could never be
     * shipped at all, which is the opposite of what settling the balance is for.
     */
    public function canShip(): bool
    {
        if ($this->hasOutstandingPreOrderItems()) {
            return false;
        }

        /**
         * An order raised only to settle a balance is a payment, not a second sale: it repeats
         * the reserved item so the customer can pay for it, and the goods leave against the
         * original order. Offering Ship here let the merchant ship the payment -- and, once
         * the reservation completed, ship the same item twice.
         */
        if ($this->settled_pre_order_items->isNotEmpty()) {
            return false;
        }

        return parent::canShip();
    }

    /**
     * The same rule for refunds: while a balance is outstanding it is settled through the
     * pre-order's own payment order, not from here. Once it is settled -- or the reservation
     * has been cancelled -- the order refunds like any other.
     */
    public function canRefund(): bool
    {
        if ($this->hasOutstandingPreOrderItems()) {
            return false;
        }

        return parent::canRefund();
    }

    /**
     * Whether any item of this order was pre-ordered.
     *
     * Reads through the relation so the result is cached on the model for the request.
     */
    public function hasPreOrderItems(): bool
    {
        return $this->pre_order_items->isNotEmpty();
    }

    /**
     * Whether any pre-order on this order is still waiting to be paid or fulfilled.
     *
     * A completed pre-order has been paid in full; a cancelled one will never be. Neither
     * should hold the order back.
     */
    public function hasOutstandingPreOrderItems(): bool
    {
        return $this->pre_order_items
            ->whereNotIn('status', [
                PreOrderItem::STATUS_COMPLETED,
                PreOrderItem::STATUS_CANCELED,
            ])
            ->isNotEmpty();
    }
}
