<?php

namespace Webkul\PreOrder;

use Webkul\Checkout\Cart as BaseCart;

class Cart extends BaseCart
{
    /**
     * Validate cart items before collecting the totals, removing an emptied cart as core does.
     */
    public function validateItems(): bool
    {
        $this->refreshCart();

        $cart = $this->getCart();

        if (
            $cart
            && $cart->items->isEmpty()
        ) {
            $this->removeCart($cart);

            return false;
        }

        return parent::validateItems();
    }
}
