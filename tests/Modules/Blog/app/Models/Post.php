<?php

namespace Modules\Blog\Models;

use Spatie\LaravelMorphMapGenerator\Tests\Fakes\BaseModel;

class Post extends BaseModel
{
    public function getMorphClass(): string
    {
        return 'post';
    }
}
