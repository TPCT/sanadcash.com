<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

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
 * @property int $where_did_you_heard_about_us
 * @property-read \App\Models\Dropdown $whereDidYouHeardAboutUs
 * @method static \Illuminate\Database\Eloquent\Builder|ContactUsForm whereWhereDidYouHeardAboutUs($value)
 * @mixin \Eloquent
 */
class ContactUsForm extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function whereDidYouHeardAboutUs(){
        return $this->belongsTo(Dropdown::class, 'where_did_you_heard_about_us', 'id');
    }
}
