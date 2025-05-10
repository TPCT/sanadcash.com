<?php

namespace App\Models;

use App\Helpers\HasAuthor;
use App\Helpers\HasMedia;
use App\Helpers\HasStatus;
use App\Helpers\HasUploads;
use App\Helpers\Utilities;
use App\Models\Block;
use App\Models\TeamMember;
use Filament\Resources\Concerns\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use OwenIt\Auditing\Auditable;
use App\Helpers\HasTranslations;

/**
 * App\Models\Dropdown
 *
 * @property int $id
 * @property int $user_id
 * @property array $title
 * @property string $brief
 * @property string $url
 * @property string $image
 * @property string $slug
 * @property string $published_at
 * @property string $category
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User|null $author
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown query()
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereBrief($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereUserId($value)
 * @property array|null $description
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown active()
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Block> $blocks
 * @property-read int|null $blocks_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TeamMember> $team_members
 * @property-read int|null $team_members_count
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Entity> $entities
 * @property-read int|null $entities_count
 * @property array $second_title
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereSecondTitle($value)
 * @property-read mixed $translations
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Package> $packages
 * @property-read int|null $packages_count
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereJsonContainsLocale(string $column, string $locale, ?mixed $value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dropdown whereJsonContainsLocales(string $column, array $locales, ?mixed $value)
 * @property-read mixed $header_image_media
 * @property-read mixed $media
 * @property-read mixed $mobile_media
 * @mixin \Eloquent
 */
class Dropdown extends Model implements \OwenIt\Auditing\Contracts\Auditable
{
    use HasFactory, HasAuthor, HasTranslations, Auditable, HasStatus, HasMedia;

    public const MENU_CATEGORY = "Menu Category";
    public const BLOCK_CATEGORY = "Block Category";
    public const WHERE_DID_YOUR_HEARD_ABOUT_US = "Where Did You Heard About Us";
    public const PACKAGE_CATEGORY = "Package Category";

    public const FAQS_CATEGORY = "FAQ Category";

    public const PACKAGE_FEATURE = "Package Feature";

    public static function getCategories(): array
    {
        return [
            self::MENU_CATEGORY => __(self::MENU_CATEGORY),
            self::BLOCK_CATEGORY => __(self::BLOCK_CATEGORY),
            self::PACKAGE_CATEGORY => __(self::PACKAGE_CATEGORY),
            self::WHERE_DID_YOUR_HEARD_ABOUT_US => __(self::WHERE_DID_YOUR_HEARD_ABOUT_US),
            self::FAQS_CATEGORY => __(self::FAQS_CATEGORY),
            self::PACKAGE_FEATURE => __(self::PACKAGE_FEATURE),
        ];
    }

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public array $translatable = [
        'title', 'description', 'image', 'second_title'
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'image' => 'array',
        'second_title' => 'array'
    ];

    public array $upload_attributes = [
        'image'
    ];

    public function blocks(){
        return $this
            ->hasMany(Block::class, 'dropdown_id', 'id');
    }

    public function packages(){
        return $this->hasMany(Package::class, 'dropdown_id', 'id');
    }
}
