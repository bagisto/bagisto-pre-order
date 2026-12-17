<?php

namespace Webkul\PreOrder\Http\Controllers\Shop;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Webkul\PreOrder\Http\Resources\WishlistResource;
use Webkul\Shop\Http\Controllers\API\WishlistController as BaseWishlistController;
use Webkul\Shop\Http\Resources\WishlistResource as BaseWishlistResource;

class WishlistController extends BaseWishlistController
{
    /**
     * Displays the listing resources if the customer has items on the wishlist.
     */
    public function index(): JsonResource
    {
        return $this->withPreOrderData(parent::index());
    }

    /**
     * Function to move item to the cart.
     *
     * @param  int  $id
     */
    public function moveToCart($id): JsonResource
    {
        return $this->withPreOrderData(parent::moveToCart($id));
    }

    /**
     * Function to remove item from the wishlist.
     *
     * @param  int  $id
     */
    public function destroy($id): JsonResource
    {
        return $this->withPreOrderData(parent::destroy($id));
    }

    /**
     * Re-serialize the wishlist items of a core response with the pre-order aware resource.
     *
     * The core controller references its own resource class statically, so it cannot be
     * swapped through the container. Rather than duplicating the core logic, the response
     * is rebuilt from the models the core resource already collected -- that way a change
     * in the core controller keeps working here.
     */
    protected function withPreOrderData(JsonResource $response): JsonResource
    {
        if ($response instanceof AnonymousResourceCollection) {
            return $this->rebuild($response);
        }

        if (is_array($response->resource)) {
            $response->resource = $this->rebuildNested($response->resource);
        }

        return $response;
    }

    /**
     * Walk a response payload and rebuild every wishlist collection found in it.
     */
    protected function rebuildNested(array $payload): array
    {
        foreach ($payload as $key => $value) {
            if ($value instanceof AnonymousResourceCollection) {
                $payload[$key] = $this->rebuild($value);
            } elseif (is_array($value)) {
                $payload[$key] = $this->rebuildNested($value);
            }
        }

        return $payload;
    }

    /**
     * Rebuild a collection of core wishlist resources from the models behind it.
     */
    protected function rebuild(AnonymousResourceCollection $collection): AnonymousResourceCollection
    {
        if (! is_a($collection->collects, BaseWishlistResource::class, true)) {
            return $collection;
        }

        return WishlistResource::collection(
            $collection->collection->map(fn ($item) => $item->resource)
        );
    }
}
