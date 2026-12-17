<?php

namespace Webkul\PreOrder\Http\Controllers\Shop;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Webkul\Marketing\Jobs\UpdateCreateSearchTerm as UpdateCreateSearchTermJob;
use Webkul\PreOrder\Http\Resources\ProductCardResource;
use Webkul\Shop\Http\Controllers\API\ProductController as BaseProductController;

class ProductController extends BaseProductController
{
    /**
     * Product listings, serialized with the pre-order aware card resource.
     */
    public function index(): JsonResource|JsonResponse
    {
        $searchData = $this->resolveSearchQueryData();

        $query = $searchData['effective_query'] ?? $searchData['original_query'];

        if (! empty($query)) {
            $products = $this->getProducts($query);

            if (count(request()->except(['mode', 'sort', 'limit'])) == 1) {
                UpdateCreateSearchTermJob::dispatch([
                    'term' => $query,
                    'results' => $products->total(),
                    'channel_id' => core()->getCurrentChannel()->id,
                    'locale' => app()->getLocale(),
                ]);
            }

            return ProductCardResource::collection($products);
        }

        $data = $this->catalogApiCache->remember('products', request()->query(), function () {
            return ProductCardResource::collection($this->getProducts(''))
                ->response()
                ->getData(true);
        });

        return response()->json($data)->withHeaders($this->catalogCacheHeaders());
    }
}
