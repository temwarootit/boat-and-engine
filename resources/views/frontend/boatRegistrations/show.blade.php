@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.show') }} {{ trans('cruds.boatRegistration.title') }}
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.boat-registrations.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.id') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->id }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.register_date') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->register_date }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.fa_response_officer') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->fa_response_officer }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.island') }}
                                    </th>
                                    <td>
                                        {{ App\Models\BoatRegistration::ISLAND_SELECT[$boatRegistration->island] ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.village') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->village }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.full_name') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->full_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.owner_phone_number') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->owner_phone_number }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.owner_address') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->owner_address }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_type') }}
                                    </th>
                                    <td>
                                        {{ App\Models\BoatRegistration::BOAT_TYPE_SELECT[$boatRegistration->boat_type] ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.date_constructed') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->date_constructed }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.number_of_boat') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->number_of_boat }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.builder_name') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->builder_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.builder_address') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->builder_address }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.intended_operation') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->intended_operation }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_length') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->boat_length }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_beam') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->boat_beam }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.registration_number') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->registration_number }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.propulsion_details') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->propulsion_details }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_output') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->engine_output }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_fuel') }}
                                    </th>
                                    <td>
                                        {{ App\Models\BoatRegistration::ENGINE_FUEL_SELECT[$boatRegistration->engine_fuel] ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_manufacturer') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->engine_manufacturer }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_type') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->engine_type }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.number_of_engine') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->number_of_engine }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.serial_number') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->serial_number }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_purposes') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->boat_purposes }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.obm_tools') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->obm_tools }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.safety_gear') }}
                                    </th>
                                    <td>
                                        {{ $boatRegistration->safety_gear }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.boat-registrations.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection