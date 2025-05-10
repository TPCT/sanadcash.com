<?php

namespace App\Models;

use App\Helpers\HasAuthor;
use App\Helpers\HasSearch;
use App\Helpers\HasSlug;
use App\Helpers\HasStatus;
use App\Helpers\HasTimestamps;
use App\Helpers\WeightedModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Searchable\SearchResult;
use App\Helpers\HasTranslations;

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
 * @property int $user_id
 * @property int $dropdown_id
 * @property array $name
 * @property float $price
 * @property array|null $offer_title
 * @property array|null $minimum_users
 * @property array|null $maximum_virtual_cards
 * @property array|null $expense_tracking
 * @property array|null $intelligent_scan
 * @property array|null $employee_wallet_support
 * @property array|null $multiple_branches
 * @property array|null $project_based_expense_tracking
 * @property array|null $workflow_approval
 * @property array|null $customized_company_policies
 * @property array|null $dedicated_account_manager
 * @property array|null $travel_management
 * @property array|null $bill_payment
 * @property int $status
 * @property int $weight
 * @property string $published_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\User $author
 * @property-read \App\Models\Dropdown $dropdown
 * @property-read mixed $translations
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Package active()
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereBillPayment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereCustomizedCompanyPolicies($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereDedicatedAccountManager($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereDropdownId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereEmployeeWalletSupport($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereExpenseTracking($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereIntelligentScan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereMaximumVirtualCards($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereMinimumUsers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereMultipleBranches($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereOfferTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereProjectBasedExpenseTracking($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereTravelManagement($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereWorkflowApproval($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereJsonContainsLocale(string $column, string $locale, ?mixed $value)
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereJsonContainsLocales(string $column, array $locales, ?mixed $value)
 * @property array $features
 * @method static \Illuminate\Database\Eloquent\Builder|Package whereFeatures($value)
 * @mixin \Eloquent
 */
class Package extends WeightedModel implements Auditable
{
    use HasFactory, HasTranslations, HasAuthor, HasStatus, \OwenIt\Auditing\Auditable, HasTimestamps;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'name' => 'array',
        'offer_title' => 'array',
        'features' => 'array'
    ];

    public array $translatable = [
        'name',
        'offer_title',
    ];

    public function dropdown(){
        return $this->belongsTo(Dropdown::class, 'dropdown_id', 'id')->where('category', Dropdown::PACKAGE_CATEGORY);
    }
}
