<?php

namespace App\Http\Requests;

use App\Models\DamageBoatDetail;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreDamageBoatDetailRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('damage_boat_detail_create');
    }

    public function rules()
    {
        return [
            'owner_fullname' => [
                'string',
                'required',
            ],
            'owner_island' => [
                'string',
                'required',
            ],
            'village' => [
                'string',
                'nullable',
            ],
            'fa_ro_name' => [
                'string',
                'required',
            ],
            'date_today' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'owner_phone_number' => [
                'string',
                'nullable',
            ],
        ];
    }
}
