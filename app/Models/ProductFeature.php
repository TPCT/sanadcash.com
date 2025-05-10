<?php

namespace App\Models;

use App\Helpers\HasAuthor;
use App\Helpers\HasMedia;
use App\Helpers\HasSlug;
use App\Helpers\HasStatus;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use App\Helpers\HasTranslations;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

/**
 * App\Models\ProductFeature
 *
 * @property int $id
 * @property int $product_id
 * @property int|null $parent_id
 * @property int $sort
 * @property string $image
 * @property array $title
 * @property array $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ProductFeature> $children
 * @property-read int|null $children_count
 * @property-read \App\Models\Product $product
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereUpdatedAt($value)
 * @property string $slug
 * @method static \Illuminate\Database\Eloquent\Builder|ProductFeature whereSlug($value)
 * @property-read \App\Models\ProductFeature|null $parent
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $ancestors The model's recursive parents.
 * @property-read int|null $ancestors_count
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $ancestorsAndSelf The model's recursive parents and itself.
 * @property-read int|null $ancestors_and_self_count
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $bloodline The model's ancestors, descendants and itself.
 * @property-read int|null $bloodline_count
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $childrenAndSelf The model's direct children and itself.
 * @property-read int|null $children_and_self_count
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $descendants The model's recursive children.
 * @property-read int|null $descendants_count
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $descendantsAndSelf The model's recursive children and itself.
 * @property-read int|null $descendants_and_self_count
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $parentAndSelf The model's direct parent and itself.
 * @property-read int|null $parent_and_self_count
 * @property-read \App\Models\ProductFeature|null $rootAncestor The model's topmost parent.
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $siblings The parent's other children.
 * @property-read int|null $siblings_count
 * @property-read \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection|\App\Models\ProductFeature[] $siblingsAndSelf All the parent's children.
 * @property-read int|null $siblings_and_self_count
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> all($columns = ['*'])
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature breadthFirst()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature depthFirst()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature doesntHaveChildren()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> get($columns = ['*'])
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature getExpressionGrammar()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature hasChildren()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature hasParent()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature isLeaf()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature isRoot()
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature tree($maxDepth = null)
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature treeOf(\Illuminate\Database\Eloquent\Model|callable $constraint, $maxDepth = null)
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature whereDepth($operator, $value = null)
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature whereJsonContainsLocale(string $column, string $locale, ?mixed $value)
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature whereJsonContainsLocales(string $column, array $locales, ?mixed $value)
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature withGlobalScopes(array $scopes)
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Builder|ProductFeature withRelationshipExpression($direction, callable $constraint, $initialDepth, $from = null, $maxDepth = null)
 * @property-read mixed $header_image_media
 * @property-read mixed $media
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> all($columns = ['*'])
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> get($columns = ['*'])
 * @property-read mixed $mobile_media
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> all($columns = ['*'])
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> get($columns = ['*'])
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> all($columns = ['*'])
 * @method static \Staudenmeir\LaravelAdjacencyList\Eloquent\Collection<int, static> get($columns = ['*'])
 * @mixin \Eloquent
 */
class ProductFeature extends Model
{
    use HasFactory, HasSlug, HasTranslations, HasRecursiveRelationships, HasMedia;

    protected $guarded = ['id', 'created_at', 'updated_at'];


    public array $upload_attributes = [
        'image'
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array'
    ];

    public array $translatable = [
        'title', 'description'
    ];


    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function children(){
        return $this->hasMany(ProductFeature::class, 'parent_id')->with('children')->orderBy('sort');
    }
}
