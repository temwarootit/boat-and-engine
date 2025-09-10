<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BoatRegistration extends Model
{
    use SoftDeletes, HasFactory;

    public $table = 'boat_registrations';

    public const ENGINE_FUEL_SELECT = [
        'Benzine' => 'Benzine',
        'Diesel'  => 'Diesel',
    ];

    protected $dates = [
        'register_date',
        'date_constructed',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const BOAT_TYPE_SELECT = [
        'Aluminium Boat'  => 'Aluminium Boat',
        'Fiberglass Boat' => 'Fiberglass Boat',
        'Wooden Boat'     => 'Wooden Boat',
        'Te Waa n O'      => 'Te Waa n O',
        'Te Waa ni Ieie'  => 'Te Waa ni Ieie',
    ];

    protected $fillable = [
        'register_date',
        'fa_response_officer',
        'island',
        'village',
        'full_name',
        'owner_phone_number',
        'owner_address',
        'boat_type',
        'date_constructed',
        'number_of_boat',
        'builder_name',
        'builder_address',
        'intended_operation',
        'boat_length',
        'boat_beam',
        'registration_number',
        'propulsion_details',
        'engine_output',
        'engine_fuel',
        'engine_manufacturer',
        'engine_type',
        'number_of_engine',
        'serial_number',
        'boat_purposes',
        'obm_tools',
        'safety_gear',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const ISLAND_SELECT = [
        'Makin Island'      => 'Makin Island',
        'Butaritari Island' => 'Butaritari Island',
        'Marakei Island'    => 'Marakei Island',
        'Abaiang Island'    => 'Abaiang Island',
        'North Tarawa'      => 'North Tarawa',
        'South Tarawa'      => 'South Tarawa',
        'Betio Island'      => 'Betio Island',
        'Maiana Island'     => 'Maiana Island',
        'Kuria Island'      => 'Kuria Island',
        'Aranuka Island'    => 'Aranuka Island',
        'Abemama Island'    => 'Abemama Island',
        'Nonouti Island'    => 'Nonouti Island',
        'Tab South'         => 'Tab South',
        'Tab North'         => 'Tab North',
        'Onotoa Island'     => 'Onotoa Island',
        'Beru Island'       => 'Beru Island',
        'Nikunau Island'    => 'Nikunau Island',
        'Tamana Island'     => 'Tamana Island',
        'Arorae Island'     => 'Arorae Island',
        'Banaba Island'     => 'Banaba Island',
        'Kiritimati Island' => 'Kiritimati Island',
        'Tabuaeran Island'  => 'Tabuaeran Island',
        'Teraina Island'    => 'Teraina Island',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getRegisterDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setRegisterDateAttribute($value)
    {
        $this->attributes['register_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getDateConstructedAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDateConstructedAttribute($value)
    {
        $this->attributes['date_constructed'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }
}
