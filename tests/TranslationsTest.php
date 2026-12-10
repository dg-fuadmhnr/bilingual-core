<?php

use DgFuadmhnr\BilingualCore\Concerns\HasParentChildTranslations;
use Illuminate\Database\Eloquent\Model;

class TestItem extends Model
{
    use HasParentChildTranslations;

    protected $table = 'test_items';

    protected $fillable = ['name', 'slug', 'language', 'parent_id'];
}

it('resolves parent and child translations', function () {
    $parent = TestItem::create([
        'name' => 'Berita',
        'slug' => 'berita',
        'language' => 'id',
    ]);

    $child = TestItem::create([
        'name' => 'News',
        'slug' => 'news',
        'language' => 'en',
        'parent_id' => $parent->id,
    ]);

    expect($parent->isParentRecord())->toBeTrue()
        ->and($child->isChildRecord())->toBeTrue()
        ->and($parent->hasTranslation('en'))->toBeTrue()
        ->and($parent->translation('en')->id)->toBe($child->id)
        ->and($child->translation('id')->id)->toBe($parent->id);
});

it('filters records by locale and deletes children when parent is deleted', function () {
    $parent = TestItem::create([
        'name' => 'Berita',
        'slug' => 'berita',
        'language' => 'id',
    ]);

    TestItem::create([
        'name' => 'News',
        'slug' => 'news',
        'language' => 'en',
        'parent_id' => $parent->id,
    ]);

    expect(TestItem::forLocale('id')->count())->toBe(1)
        ->and(TestItem::forLocale('en')->count())->toBe(1);

    $parent->delete();

    expect(TestItem::count())->toBe(0);
});
