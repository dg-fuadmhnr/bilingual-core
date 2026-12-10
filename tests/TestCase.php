<?php

namespace DgFuadmhnr\BilingualCore\Tests;

use DgFuadmhnr\BilingualCore\BilingualCoreServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('test_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('language', 5)->default('id');
            $table->foreignId('parent_id')->nullable()->constrained('test_items')->nullOnDelete();
            $table->timestamps();
        });
    }

    protected function getPackageProviders($app): array
    {
        return [
            BilingualCoreServiceProvider::class,
        ];
    }
}
