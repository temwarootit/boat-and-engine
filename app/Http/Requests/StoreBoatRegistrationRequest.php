<?php

namespace App\Http\Requests;

use App\Models\BoatRegistration;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreBoatRegistrationRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('boat_registration_create');
    }

    public function rules()
    {
        return [
            'register_date' => [
                'required',
                'date_format:' . config('panel.date_format'),
            ],
            'fa_response_officer' => [
                'string',
                'required',
            ],
            'village' => [
                'string',
                'required',
            ],
            'full_name' => [
                'string',
                'required',
            ],
            'owner_phone_number' => [
                'string',
                'nullable',
            ],
            'owner_address' => [
                'string',
                'required',
            ],
            'boat_type' => [
                'required',
            ],
            'date_constructed' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'number_of_boat' => [
                'string',
                'required',
            ],
            'builder_name' => [
                'string',
                'nullable',
            ],
            'builder_address' => [
                'string',
                'nullable',
            ],
            'intended_operation' => [
                'string',
                'nullable',
            ],
            'boat_length' => [
                'string',
                'nullable',
            ],
            'boat_beam' => [
                'string',
                'nullable',
            ],
            'registration_number' => [
                'string',
                'nullable',
            ],
            'propulsion_details' => [
                'string',
                'nullable',
            ],
            'engine_output' => [
                'string',
                'nullable',
            ],
            'engine_manufacturer' => [
                'string',
                'nullable',
            ],
            'engine_type' => [
                'string',
                'nullable',
            ],
            'number_of_engine' => [
                'string',
                'nullable',
            ],
            'serial_number' => [
                'string',
                'nullable',
            ],
            'boat_purposes' => [
                'string',
                'required',
            ],
            'obm_tools' => [
                'string',
                'nullable',
            ],
            'safety_gear' => [
                'string',
                'nullable',
            ],
        ];
    }
}
