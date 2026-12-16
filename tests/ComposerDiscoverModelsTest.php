<?php

use Composer\Autoload\ClassLoader;
use Illuminate\Database\Eloquent\Relations\Relation;
use Modules\Blog\Models\Post;
use Modules\Shop\Models\Catalog\Product;
use Spatie\LaravelMorphMapGenerator\Cache\FilesystemMorphMapCacheDriver;
use Spatie\LaravelMorphMapGenerator\Cache\MorphMapCacheDriver;
use Spatie\LaravelMorphMapGenerator\ComposerDiscoverModels;
use Spatie\LaravelMorphMapGenerator\DiscoverModels;
use Spatie\LaravelMorphMapGenerator\MorphMapGenerator;
use Spatie\LaravelMorphMapGenerator\MorphMapGeneratorServiceProvider;
use Spatie\LaravelMorphMapGenerator\Tests\Fakes\BaseModel;
use Spatie\LaravelMorphMapGenerator\Tests\Fakes\GeneralModel;
use Spatie\TemporaryDirectory\TemporaryDirectory;

beforeEach(function () {
    $this->loader = new ClassLoader(__DIR__ . '/Modules/vendor');
    $this->loader->addPsr4('Modules\\', __DIR__ . '/Modules');
    $this->loader->addPsr4('Modules\\Blog\\', __DIR__ . '/Modules/Blog/app');
    $this->loader->addPsr4('Modules\\Shop\\', [__DIR__ . '/Modules/Shop/app/Model', __DIR__ . '/Modules/Shop/app']);
    $this->loader->register();

    $this->temporaryDirectory = (new TemporaryDirectory())->create();

    MorphMapGenerator::$resolveCallback = null;
    Relation::morphMap([], false);

    config()->set('morph-map-generator.paths', [__DIR__ . '/Modules/*/app/Models']);
    config()->set('morph-map-generator.base_models', [BaseModel::class]);

    $this->app->extend(MorphMapCacheDriver::class, fn () => resolve(FilesystemMorphMapCacheDriver::class, [
        'config' => ['path' => $this->temporaryDirectory->path('cache')],
    ]));
});

afterEach(function () {
    $this->loader->unregister();
    $this->temporaryDirectory->delete();
    Relation::morphMap([], false);
});

it('can discover PSR-4 module models through wildcard paths', function (string $discovery) {
    $this->app->bind(DiscoverModels::class, ComposerDiscoverModels::class);

    if ($discovery === 'direct') {
        $models = ComposerDiscoverModels::create()
            ->withPaths(config('morph-map-generator.paths'))
            ->withBaseModels([BaseModel::class])
            ->discover();

        $map = MorphMapGenerator::create()->generate($models);
    }

    if ($discovery === 'boot') {
        config()->set('morph-map-generator.autogenerate', true);
        $this->app->getProvider(MorphMapGeneratorServiceProvider::class)->boot($this->app->make(MorphMapCacheDriver::class));

        $map = Relation::morphMap();
    }

    if ($discovery === 'cache') {
        $this->artisan('morph-map:cache')->assertExitCode(0)->run();

        $map = $this->app->make(MorphMapCacheDriver::class)->get();
    }

    expect($map)->toEqual([
        'post' => Post::class,
        'product' => Product::class,
    ]);
})->with(['direct', 'boot', 'cache']);

it('keeps the existing discovery behavior unless opted in', function () {
    $models = DiscoverModels::create()
        ->withPaths(config('morph-map-generator.paths'))
        ->withBaseModels([BaseModel::class])
        ->discover();

    expect($models)->toBeEmpty();
});

it('still respects ignored models with Composer discovery', function () {
    $models = ComposerDiscoverModels::create()
        ->withPaths(config('morph-map-generator.paths'))
        ->withBaseModels([BaseModel::class])
        ->ignoreModels([Post::class])
        ->discover();

    expect(MorphMapGenerator::create()->generate($models))->toEqual([
        'product' => Product::class,
    ]);
});

it('falls back to the base path and root namespace for files without a PSR-4 mapping', function () {
    $path = $this->temporaryDirectory->path('Fakes');
    copy(__DIR__ . '/Fakes/GeneralModel.php', $path . '/GeneralModel.php');

    $models = ComposerDiscoverModels::create()
        ->withPaths([$path])
        ->withBasePath($this->temporaryDirectory->path())
        ->withRootNamespace('Spatie\\LaravelMorphMapGenerator\\Tests\\')
        ->withBaseModels([BaseModel::class])
        ->discover();

    expect(MorphMapGenerator::create()->generate($models))->toEqual([
        'general' => GeneralModel::class,
    ]);
});
