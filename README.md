# Automatically generate morph maps in your Laravel application

[![Latest Version on Packagist](https://img.shields.io/packagist/v/spatie/laravel-morph-map-generator.svg?style=flat-square)](https://packagist.org/packages/spatie/laravel-morph-map-generator)
![Tests](https://github.com/spatie/laravel-morph-map-generator/workflows/Tests/badge.svg)
![Psalm](https://github.com/spatie/laravel-morph-map-generator/workflows/Psalm/badge.svg)
![Check & fix styling](https://github.com/spatie/laravel-morph-map-generator/workflows/Check%20&%20fix%20styling/badge.svg)
[![Total Downloads](https://img.shields.io/packagist/dt/spatie/laravel-morph-map-generator.svg?style=flat-square)](https://packagist.org/packages/spatie/laravel-morph-map-generator)

With this package, you shouldn't worry about forgetting to add models to your application's morph map. Each model will autoregister itself in the morph map. The only thing you should do is implementing the `getMorphClass` method on your models like this:

```php
class Post extends Model
{
    public function getMorphClass(): string {
        return 'post';
    }
}
```

From now on, the `Post` model will be represented as `post` within your morph map.

## Support us

[<img src="https://spatie.be/github-ad-image/laravel-morph-map-generator.jpg" width="419px" />](https://spatie.be/github-ad-click/laravel-morph-map-generator)

We invest many resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require spatie/laravel-morph-map-generator
```

You can publish the config file with:

```bash
php artisan vendor:publish --provider="Spatie\LaravelMorphMapGenerator\MorphMapGeneratorServiceProvider" --tag="config"
```

This is the contents of the published config file:

```php
return [
    /*
    * When enabled, morph maps will be automatically generated when the
    * application is booted.
    */

    'autogenerate' => true,

    /**
     * Change the base directory if the models don't reside in the default App namespace.
     *
     * For example, the base directory would become 'src' if:
     * - Application is in src/App
     * - Models are in src/Domain
     */

    'base_directory' => '/',

    /*
    * Within these paths, the package will search for models to be included
    * in the generated morph map.
    */

    'paths' => [
        app_path(),
    ],

    /*
    * Only models that extend from one of the base models defined here will
    * be included in the generated morph map.
    */

    'base_models' => [
        Illuminate\Database\Eloquent\Model::class,
    ],

    /*
    * When generating the morph map, these models will not be included.
    */

    'ignored_models' => [],


    /*
    * Morph maps can be cached, there's a `FilesystemMorphMapCacheDriver` which
    * stores the morph map as a file in a directory or you can also use the
    * Laravel built-in cache by using `LaravelMorphMapCacheDriver`.
    *
    * Both drivers have their own config:
    * - `FilesystemMorphMapCacheDriver` requires a `path` to store the file
    * - `LaravelMorphMapCacheDriver` requires a `key` for storage
    */

    'cache' => [
        'type' => Spatie\LaravelMorphMapGenerator\Cache\FilesystemMorphMapCacheDriver::class,
        'path' => storage_path('app/morph-map-generator'),
    ],
];
```

## Usage

First, you have to implement `getMorphClass` for the models you want to include in your morph map. We suggest you create a new base model class in your application from which all your models extend. So you could throw an exception when `getMorphClass` was not yet implemented:

```php
use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends Model
{
    public function getMorphClass()
    {
        throw new Exception('The model should implement `getMorphClass`');
    }
}
```

When a model is not implementing `getMorphClass`, it will throw an exception when building the generated morph map, making it possible to quickly find models that do not have a morph map entry.

When `autogenerate` is enabled in the `morph-map-generator` config file, the morph map in your application will be dynamically generated each time the application boots. This is great in development environments since each time your application boots, the morph map is regenerated. For performance reasons, you should cache the dynamically generated morph map by running the following command:

```bash
php artisan morph-map:cache
```

Removing a cached morph map can be done by running:

```php
php artisan morph-map:clear
```

When using Laravel 11+, the morph map can also be cached by using Laravel's optimize commands: `optimize` and `optimize:clear`

### Using a custom resolver

You can also determine morph class values programmatically by using a custom resolver. For example, you could use the following to automatically derive the value based on the singular form of the model's table name:

```php
MorphMapGenerator::resolveUsing(fn ($model) => Str::singular($model->getTable()));
```

Be warned! When the output of the closure above is not stable then you'll manually need to update all the `morhp_type` columns within your database. Using something like the table name is a good idea since those do not change that often.

You may set the resolver in the `boot` method of one of your service providers.

### Discovering models with Composer

For modular applications where directory names don't match namespaces, you can opt in to Composer's PSR-4 mappings. For example, a model in `Modules/Blog/app/Models/Post.php` can use the namespace `Modules\Blog\Models`.

Bind the Composer discoverer in the `register` method of your application's service provider:

```php
use Spatie\LaravelMorphMapGenerator\ComposerDiscoverModels;
use Spatie\LaravelMorphMapGenerator\DiscoverModels;

public function register(): void
{
    $this->app->bind(DiscoverModels::class, ComposerDiscoverModels::class);
}
```

Configure the directories to search in `config/morph-map-generator.php`. Paths already support wildcards:

```php
'paths' => [
    app_path(),
    base_path('Modules/*/app/Models'),
],
```

The Composer discoverer uses the most specific matching PSR-4 directory from the registered Composer 2 loaders. When no mapping matches, it falls back to the existing `base_directory` and root namespace behavior. Existing installations keep the default discoverer unless they add the binding above.

The binding applies to automatic discovery and `morph-map:cache`. Clear an existing morph map cache with `php artisan morph-map:clear` after changing discoverers. You can also bind your own `DiscoverModels` subclass and override its protected discovery methods.

### Models outside your path

Some models like the default Laravel User model and models defined by packages will not be discovered by this package since it only searches for models within the app path and not the complete vendor directory. You can include these models in your morph map by using the default [morph map](https://laravel.com/docs/12.x/eloquent-relationships#custom-polymorphic-types) feature from Laravel:

```php
Relation::enforceMorphMap([
    'post' => 'App\Models\Post',
    'video' => 'App\Models\Video',
]);
```

## Testing

``` bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](https://github.com/spatie/.github/blob/main/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Ruben Van Assche](https://github.com/rubenvanassche)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
