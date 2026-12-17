<?php

namespace Webkul\PreOrder\Http\Resources;

use Illuminate\Http\Request;
use Webkul\Shop\Http\Resources\WishlistResource as BaseWishlistResource;

class WishlistResource extends BaseWishlistResource
{
    /**
     * Transform the resource into an array.
     *
     * The wishlist Blade decides between the "Preorder" and the "Move To Cart" button from
     * `product.allow_preorder` and `product.quantity`, which the core product resource does
     * not carry, so the product is serialized with the pre-order aware resource here.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            ...parent::toArray($request),

            'product' => new ProductResource($this->product),
        ];
    }
}
