<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DamageBoatDetail extends Model
{
    use SoftDeletes, HasFactory;

    public $table = 'damage_boat_details';

    protected $dates = [
        'date_today',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'owner_fullname',
        'owner_island',
        'village',
        'fa_ro_name',
        'date_today',
        'owner_phone_number',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getDateTodayAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDateTodayAttribute($value)
    {
        $this->attributes['date_today'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }
}
