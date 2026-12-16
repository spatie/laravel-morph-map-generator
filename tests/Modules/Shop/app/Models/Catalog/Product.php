<?php

namespace Modules\Shop\Models\Catalog;

use Spatie\LaravelMorphMapGenerator\Tests\Fakes\BaseModel;

class Product extends BaseModel
{
    public function getMorphClass(): string
    {
        return 'product';
    }
}
