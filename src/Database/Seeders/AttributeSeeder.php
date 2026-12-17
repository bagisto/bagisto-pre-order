<?php

namespace Webkul\PreOrder\Database\Seeders;

use Illuminate\Database\Seeder;
use Webkul\Attribute\Repositories\AttributeFamilyRepository;
use Webkul\Attribute\Repositories\AttributeRepository;

class AttributeSeeder extends Seeder
{
    /**
     * Create a new seeder instance.
     */
    public function __construct(
        protected AttributeRepository $attributeRepository,
        protected AttributeFamilyRepository $attributeFamilyRepository,
    ) {}

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributesData = [
            [
                'code' => 'allow_preorder',
                'type' => 'boolean',
                'admin_name' => 'Allow Preorder',
                'validation' => '',
            ], [
                'code' => 'preorder_qty',
                'type' => 'text',
                'admin_name' => 'Preorder Qty',
                'validation' => 'numeric',
            ], [
                'code' => 'preorder_availability',
                'type' => 'date',
                'admin_name' => 'Product Availability',
                'validation' => '',
            ],
        ];

        $attributes = [];

        foreach ($attributesData as $attributeData) {
            $attributes[] = $this->createAttribute($attributeData);
        }

        foreach ($this->attributeFamilyRepository->all() as $attributeFamily) {
            $generalGroup = $attributeFamily->attribute_groups()
                ->where('code', 'general')
                ->first();

            if (! $generalGroup) {
                continue;
            }

            foreach ($attributes as $attribute) {
                if ($generalGroup->custom_attributes()->wherePivot('attribute_id', $attribute->id)->count()) {
                    continue;
                }

                $generalGroup->custom_attributes()->attach($attribute->id, [
                    'position' => $generalGroup->custom_attributes()->count() + 1,
                ]);
            }
        }
    }

    /**
     * Create (or fetch) a pre-order attribute.
     */
    protected function createAttribute(array $attributeData)
    {
        $attribute = $this->attributeRepository->findOneByField('code', $attributeData['code']);

        if (! $attribute) {
            $attribute = $this->attributeRepository->create(array_merge([
                'is_required' => 0,
                'is_unique' => 0,
                'value_per_locale' => 0,
                'value_per_channel' => 1,
                'is_filterable' => 0,
                'is_configurable' => 0,
                'is_visible_on_front' => 0,
                'is_user_defined' => 1,
            ], $attributeData));
        }

        /**
         * Seed the English translatable name so the attribute label
         * matches its admin name on the storefront/admin.
         */
        if (! $attribute->hasTranslation('en')) {
            $attribute->translateOrNew('en')->name = $attributeData['admin_name'];

            $attribute->save();
        }

        return $attribute;
    }
}
