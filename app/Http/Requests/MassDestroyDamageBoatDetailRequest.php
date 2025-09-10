<?php

namespace App\Http\Requests;

use App\Models\DamageBoatDetail;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyDamageBoatDetailRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('damage_boat_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:damage_boat_details,id',
        ];
    }
}
