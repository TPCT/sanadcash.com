<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Helpers{
/**
 * App\Helpers\WeightedModel
 *
 * @method static \Illuminate\Database\Eloquent\Builder|WeightedModel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WeightedModel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WeightedModel query()
 * @mixin \Eloquent
 */
	class WeightedModel extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Audit
 *
 * @property int $id
 * @property string|null $user_type
 * @property int|null $user_id
 * @property string $event
 * @property string $auditable_type
 * @property int $auditable_id
 * @property string|null $old_values
 * @property string|null $new_values
 * @property string|null $url
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $tags
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Audit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Audit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Audit permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit query()
 * @method static \Illuminate\Database\Eloquent\Builder|Audit role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereAuditableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereAuditableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereEvent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereNewValues($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereOldValues($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUserType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
	class Audit extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Block
 *
 * @property int $id
 * @property string $title
 * @property string|null $second_title
 * @property string|null $description
 * @property string|null $image
 * @property string|null $features
 * @property string|null $buttons
 * @property int $user_id
 * @property int $dropdown_id
 * @property string $slug
 * @property string $published_at
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Block newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Block newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Block query()
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereButtons($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereDropdownId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereFeatures($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereSecondTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereUserId($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \App\Models\Dropdown $dropdown
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereLocales(string $column, array $locales)
 * @property array|null $content
 * @method static \Illuminate\Database\Eloquent\Builder|Block active()
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereContent($value)
 * @property array|null $bullets
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereBullets($value)
 * @property-read \App\Models\User $user
 * @property-read array $section_ids
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Section> $sections
 * @property-read int|null $sections_count
 * @method static \Illuminate\Database\Eloquent\Builder|Block section($section)
 * @property-read mixed $translations
 * @property string|null $youtube_video_url
 * @method static \Illuminate\Database\Eloquent\Builder|Block whereYoutubeVideoUrl($value)
 * @mixin \Eloquent
 */
	class Block extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\ContactUsForm
 *
 * @property int $id
 * @property string $company_name
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $mobile
 * @property string $message
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm query()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class ContactUsForm extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\DemoBookingForm
 *
 * @property int $id
 * @property int $where_did_you_heard_about_us
 * @property string $company_name
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $mobile
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\Dropdown $whereDidYouHeardAboutUs
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm query()
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DemoBookingForm whereWhereDidYouHeardAboutUs($value)
 * @mixin \Eloquent
 */
	class DemoBookingForm extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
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
 * @mixin \Eloquent
 */
	class Dropdown extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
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
 * @mixin \Eloquent
 */
	class Faq extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\FileExtension
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $extension
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension query()
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension whereExtension($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FileExtension whereUserId($value)
 * @mixin \Eloquent
 */
	class FileExtension extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\HeaderImage
 *
 * @property int $id
 * @property int $user_id
 * @property string $path
 * @property array $image
 * @property array $title
 * @property array $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage query()
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|HeaderImage active()
 * @property-read \App\Models\User $user
 * @property-read mixed $translations
 * @mixin \Eloquent
 */
	class HeaderImage extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\Menu
 *
 * @property int $id
 * @property int $user_id
 * @property array $title
 * @property string $category
 * @property array $links
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @method static \Illuminate\Database\Eloquent\Builder|Menu newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Menu newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Menu query()
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereLinks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereUserId($value)
 * @property int $dropdown_id
 * @property string $published_at
 * @property int $status
 * @property-read \App\Models\Dropdown $dropdown
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereDropdownId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereStatus($value)
 * @property string|null $view_all_link
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereViewAllLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Menu active()
 * @property-read \App\Models\User $user
 * @property array|null $buttons
 * @method static \Illuminate\Database\Eloquent\Builder|Menu whereButtons($value)
 * @mixin \Eloquent
 */
	class Menu extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\News
 *
 * @property int $id
 * @property string|null $image
 * @property array $title
 * @property array|null $description
 * @property array|null $content
 * @property array|null $header_image
 * @property array|null $header_title
 * @property array|null $header_description
 * @property int $user_id
 * @property string $slug
 * @property string $published_at
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \App\Models\Seo $seo
 * @method static \Illuminate\Database\Eloquent\Builder|News active()
 * @method static \Illuminate\Database\Eloquent\Builder|News newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|News newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|News query()
 * @method static \Illuminate\Database\Eloquent\Builder|News whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereHeaderDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereHeaderImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereHeaderTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|News wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereUserId($value)
 * @property string $slider
 * @method static \Illuminate\Database\Eloquent\Builder|News whereSlider($value)
 * @property-read \App\Models\User $user
 * @property int $category_id
 * @property int $heading_news
 * @property-read \App\Models\Dropdown $category
 * @method static \Illuminate\Database\Eloquent\Builder|News whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereHeadingNews($value)
 * @property-read mixed $translations
 * @property string $news_category
 * @method static \Illuminate\Database\Eloquent\Builder|News whereNewsCategory($value)
 * @mixin \Eloquent
 */
	class News extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable, \Spatie\Searchable\Searchable {}
}

namespace App\Models{
/**
 * App\Models\Package
 *
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Package newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Package newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Package query()
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Package extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Page
 *
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Page newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Page newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Page query()
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereUpdatedAt($value)
 * @property array $title
 * @property array|null $keywords
 * @property array|null $header_image
 * @property array|null $header_title
 * @property array|null $header_description
 * @property array|null $description
 * @property array|null $content
 * @property array|null $footer_content
 * @property int $user_id
 * @property string $slug
 * @property string $view
 * @property string $published_at
 * @property int $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \App\Models\Seo $seo
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereFooterContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereHeaderDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereHeaderImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereHeaderTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Page wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereView($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page active()
 * @property-read \App\Models\User $user
 * @property string|null $prefix
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Section> $sections
 * @property-read int|null $sections_count
 * @method static \Illuminate\Database\Eloquent\Builder|Page wherePrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page section($section)
 * @property int $direct_access
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Page whereDirectAccess($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Page directAccess()
 * @property-read mixed $link
 * @mixin \Eloquent
 */
	class Page extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable, \Spatie\Searchable\Searchable {}
}

namespace App\Models{
/**
 * App\Models\Product
 *
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Product newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Product newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Product query()
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Product extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Seo
 *
 * @property int $id
 * @property int $user_id
 * @property string $model_type
 * @property int $model_id
 * @property array|null $title
 * @property array|null $description
 * @property array|null $image
 * @property \App\Models\User $author
 * @property string|null $robots
 * @property array|null $keywords
 * @property array|null $canonical_url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @method static \Illuminate\Database\Eloquent\Builder|Seo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Seo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Seo query()
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereAuthor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereCanonicalUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereModelType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereRobots($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Seo whereUserId($value)
 * @property-read \App\Models\User $user
 * @property-read mixed $translations
 * @mixin \Eloquent
 */
	class Seo extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\SeoLink
 *
 * @property int $id
 * @property int $user_id
 * @property string $path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \App\Models\Seo $seo
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink query()
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SeoLink whereUserId($value)
 * @property-read \App\Models\User $user
 * @mixin \Eloquent
 */
	class SeoLink extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\Slider
 *
 * @property int $id
 * @property int $user_id
 * @property int $dropdown_id
 * @property string|null $image
 * @property string|null $icon
 * @property array $title
 * @property array $second_title
 * @property array $description
 * @property int $status
 * @property string $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @method static \Illuminate\Database\Eloquent\Builder|Slider active()
 * @method static \Illuminate\Database\Eloquent\Builder|Slider newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Slider newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Slider query()
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereDropdownId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereSecondTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereUserId($value)
 * @property string $slides
 * @property string $slug
 * @property-read \App\Models\Dropdown $dropdown
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereSlides($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereSlug($value)
 * @property array|null $bullets
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereBullets($value)
 * @property string $category
 * @method static \Illuminate\Database\Eloquent\Builder|Slider whereCategory($value)
 * @property-read \App\Models\User $user
 * @property-read mixed $translations
 * @mixin \Eloquent
 */
	class Slider extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\Translation
 *
 * @property int $id
 * @property int $user_id
 * @property int $translation_category_id
 * @property string $lang
 * @property string $key
 * @property string|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \App\Models\TranslationCategory|null $category
 * @method static \Illuminate\Database\Eloquent\Builder|Translation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Translation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Translation query()
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereLang($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereTranslationCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation whereLocales(string $column, array $locales)
 * @property-read \App\Models\User $user
 * @property-read mixed $translations
 * @mixin \Eloquent
 */
	class Translation extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\TranslationCategory
 *
 * @property int $id
 * @property int $user_id
 * @property string $category
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Translation> $translations
 * @property-read int|null $translations_count
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory whereUserId($value)
 * @property string $title
 * @method static \Illuminate\Database\Eloquent\Builder|TranslationCategory whereTitle($value)
 * @property-read \App\Models\User $user
 * @mixin \Eloquent
 */
	class TranslationCategory extends \Eloquent implements \OwenIt\Auditing\Contracts\Auditable {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property mixed $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @property string $ip_address
 * @property int $banned
 * @method static \Illuminate\Database\Eloquent\Builder|User whereBanned($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereIpAddress($value)
 * @property string $last_logged_at
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastLoggedAt($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
	class User extends \Eloquent implements \Filament\Models\Contracts\FilamentUser {}
}

namespace App\Models{
/**
 * App\Models\Visitor
 *
 * @property int $id
 * @property string|null $method
 * @property string|null $request
 * @property string|null $url
 * @property string|null $referer
 * @property string|null $languages
 * @property string|null $useragent
 * @property string|null $headers
 * @property string|null $device
 * @property string|null $platform
 * @property string|null $browser
 * @property string|null $ip
 * @property string|null $visitable_type
 * @property int|null $visitable_id
 * @property string|null $visitor_type
 * @property int|null $visitor_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor query()
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereBrowser($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereDevice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereHeaders($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereLanguages($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor wherePlatform($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereReferer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereRequest($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereUseragent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereVisitableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereVisitableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereVisitorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor whereVisitorType($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|Visitor withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
	class Visitor extends \Eloquent {}
}

