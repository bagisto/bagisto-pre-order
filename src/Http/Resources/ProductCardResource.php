<?php

namespace Webkul\PreOrder\Http\Resources;

use Illuminate\Http\Request;
use Webkul\Product\Helpers\ConfigurableOption;
use Webkul\Shop\Http\Resources\ProductCardResource as BaseProductCardResource;

class ProductCardResource extends BaseProductCardResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = parent::toArray($request);

        $data['allow_preorder'] = (bool) $this->allow_preorder;

        $data['quantity'] = $this->getTypeInstance()->totalQuantity();

        if ($this->type == 'configurable') {
            $data['config'] = app(ConfigurableOption::class)->getConfigurationConfig($this);
        }

        return $data;
    }
}
