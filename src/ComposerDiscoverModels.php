<?php

namespace Spatie\LaravelMorphMapGenerator;

use Composer\Autoload\ClassLoader;
use Illuminate\Support\Str;
use SplFileInfo;

class ComposerDiscoverModels extends DiscoverModels
{
    protected function fullyQualifiedClassNameFromFile(SplFileInfo $file): string
    {
        $path = $file->getRealPath();
        $class = null;
        $longestDirectory = 0;

        foreach (ClassLoader::getRegisteredLoaders() as $loader) {
            foreach ($loader->getPrefixesPsr4() as $namespace => $directories) {
                foreach ($directories as $directory) {
                    $directory = realpath($directory);

                    if ($directory === false) {
                        continue;
                    }

                    $directory .= DIRECTORY_SEPARATOR;

                    if (strpos($path, $directory) !== 0) {
                        continue;
                    }

                    if (strlen($directory) <= $longestDirectory) {
                        continue;
                    }

                    $longestDirectory = strlen($directory);
                    $relativePath = substr($path, $longestDirectory);
                    $class = $namespace . str_replace(DIRECTORY_SEPARATOR, '\\', Str::replaceLast('.php', '', $relativePath));
                }
            }
        }

        return $class ?? parent::fullyQualifiedClassNameFromFile($file);
    }
}
