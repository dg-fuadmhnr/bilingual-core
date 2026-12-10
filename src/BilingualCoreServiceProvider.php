<?php

namespace DgFuadmhnr\BilingualCore;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class BilingualCoreServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('bilingual-core')
            ->hasConfigFile()
            ->hasTranslations();
    }
}
