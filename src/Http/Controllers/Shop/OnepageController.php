<?php

namespace Webkul\PreOrder\Http\Controllers\Shop;

use Illuminate\Http\Resources\Json\JsonResource;
use Webkul\Checkout\Facades\Cart;
use Webkul\Payment\Facades\Payment;
use Webkul\Shipping\Facades\Shipping;
use Webkul\Shop\Http\Controllers\API\OnepageController as BaseOnepageController;
use Webkul\Shop\Http\Requests\CartAddressRequest;

class OnepageController extends BaseOnepageController
{
    /**
     * Store customer address, offering only free shipping when a pre-order balance is paid.
     */
    public function storeAddress(CartAddressRequest $cartAddressRequest): JsonResource
    {
        $params = $cartAddressRequest->all();

        if (Cart::requiresSignInToCheckout()) {
            return $this->redirectToSignIn();
        }

        if (Cart::hasError()) {
            return new JsonResource([
                'redirect' => true,
                'redirect_url' => route('shop.checkout.cart.index'),
            ]);
        }

        $isPreOrderPayment = $this->isPreOrderPayment();

        Cart::saveAddresses($params);

        Cart::collectTotals();

        if (Cart::getCart()?->haveStockableItems()) {
            if (! $rates = Shipping::collectRates()) {
                return new JsonResource([
                    'redirect' => true,
                    'redirect_url' => route('shop.checkout.cart.index'),
                ]);
            }

            if (
                $isPreOrderPayment
                && isset($rates['shippingMethods']['free'])
            ) {
                $rates['shippingMethods'] = [
                    'free' => $rates['shippingMethods']['free'],
                ];
            }

            return new JsonResource([
                'redirect' => false,
                'data' => $rates,
            ]);
        }

        return new JsonResource([
            'redirect' => false,
            'data' => Payment::getSupportedPaymentMethods(),
        ]);
    }

    /**
     * Whether the cart pays a pre-order balance.
     */
    protected function isPreOrderPayment(): bool
    {
        foreach (Cart::getCart()?->items ?? [] as $item) {
            if (! empty($item->additional['pre_order_payment'])) {
                return true;
            }
        }

        return false;
    }
}
