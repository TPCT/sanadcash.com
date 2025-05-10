<?php

namespace App\Models;

use App\Helpers\HasAuthor;
use App\Helpers\HasStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use App\Helpers\HasTranslations;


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
class DemoBookingForm extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function whereDidYouHeardAboutUs(){
        return $this->belongsTo(Dropdown::class, 'where_did_you_heard_about_us', 'id');
    }
}
