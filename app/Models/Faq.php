<?php

namespace App\Models;

use App\Helpers\HasAuthor;
use App\Helpers\HasStatus;
use App\Helpers\WeightedModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use App\Helpers\HasTranslations;

/**
 * App\Models\FAQ
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User|null $author
 * @property-read mixed $translations
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ active()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ query()
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|FAQ whereLocales(string $column, array $locales)
 * @property int $id
 * @property int $user_id
 * @property array $title
 * @property array $description
 * @property int $status
 * @property string $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereUserId($value)
 * @property int $weight
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereJsonContainsLocale(string $column, string $locale, ?mixed $value)
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereJsonContainsLocales(string $column, array $locales, ?mixed $value)
 * @property int $dropdown_id
 * @method static \Illuminate\Database\Eloquent\Builder|Faq whereDropdownId($value)
 * @mixin \Eloquent
 */
class Faq extends WeightedModel implements \OwenIt\Auditing\Contracts\Auditable
{

    use HasFactory, HasAuthor, HasTranslations, Auditable, HasStatus;

    public array $translatable = [
        'title', 'description'
    ];

    protected $guarded = [
        'id', 'created_at', 'updated_at'
    ];

     protected $casts = [
         'title' => 'array',
         'description' => 'array'
     ];

     public static function getCategoryList(){
         return Dropdown::whereCategory(Dropdown::FAQS_CATEGORY)->get()->pluck('title', 'id')->all();
     }
}
