@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.edit') }} {{ trans('cruds.boatRegistration.title_singular') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route("frontend.boat-registrations.update", [$boatRegistration->id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="form-group">
                            <label class="required" for="register_date">{{ trans('cruds.boatRegistration.fields.register_date') }}</label>
                            <input class="form-control date" type="text" name="register_date" id="register_date" value="{{ old('register_date', $boatRegistration->register_date) }}" required>
                            @if($errors->has('register_date'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('register_date') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.register_date_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="fa_response_officer">{{ trans('cruds.boatRegistration.fields.fa_response_officer') }}</label>
                            <input class="form-control" type="text" name="fa_response_officer" id="fa_response_officer" value="{{ old('fa_response_officer', $boatRegistration->fa_response_officer) }}" required>
                            @if($errors->has('fa_response_officer'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('fa_response_officer') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.fa_response_officer_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('cruds.boatRegistration.fields.island') }}</label>
                            <select class="form-control" name="island" id="island">
                                <option value disabled {{ old('island', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\BoatRegistration::ISLAND_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('island', $boatRegistration->island) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('island'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('island') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.island_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="village">{{ trans('cruds.boatRegistration.fields.village') }}</label>
                            <input class="form-control" type="text" name="village" id="village" value="{{ old('village', $boatRegistration->village) }}" required>
                            @if($errors->has('village'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('village') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.village_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="full_name">{{ trans('cruds.boatRegistration.fields.full_name') }}</label>
                            <input class="form-control" type="text" name="full_name" id="full_name" value="{{ old('full_name', $boatRegistration->full_name) }}" required>
                            @if($errors->has('full_name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('full_name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.full_name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="owner_phone_number">{{ trans('cruds.boatRegistration.fields.owner_phone_number') }}</label>
                            <input class="form-control" type="text" name="owner_phone_number" id="owner_phone_number" value="{{ old('owner_phone_number', $boatRegistration->owner_phone_number) }}">
                            @if($errors->has('owner_phone_number'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('owner_phone_number') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.owner_phone_number_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="owner_address">{{ trans('cruds.boatRegistration.fields.owner_address') }}</label>
                            <input class="form-control" type="text" name="owner_address" id="owner_address" value="{{ old('owner_address', $boatRegistration->owner_address) }}" required>
                            @if($errors->has('owner_address'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('owner_address') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.owner_address_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required">{{ trans('cruds.boatRegistration.fields.boat_type') }}</label>
                            <select class="form-control" name="boat_type" id="boat_type" required>
                                <option value disabled {{ old('boat_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\BoatRegistration::BOAT_TYPE_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('boat_type', $boatRegistration->boat_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('boat_type'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('boat_type') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.boat_type_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="date_constructed">{{ trans('cruds.boatRegistration.fields.date_constructed') }}</label>
                            <input class="form-control date" type="text" name="date_constructed" id="date_constructed" value="{{ old('date_constructed', $boatRegistration->date_constructed) }}">
                            @if($errors->has('date_constructed'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('date_constructed') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.date_constructed_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="number_of_boat">{{ trans('cruds.boatRegistration.fields.number_of_boat') }}</label>
                            <input class="form-control" type="text" name="number_of_boat" id="number_of_boat" value="{{ old('number_of_boat', $boatRegistration->number_of_boat) }}" required>
                            @if($errors->has('number_of_boat'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('number_of_boat') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.number_of_boat_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="builder_name">{{ trans('cruds.boatRegistration.fields.builder_name') }}</label>
                            <input class="form-control" type="text" name="builder_name" id="builder_name" value="{{ old('builder_name', $boatRegistration->builder_name) }}">
                            @if($errors->has('builder_name'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('builder_name') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.builder_name_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="builder_address">{{ trans('cruds.boatRegistration.fields.builder_address') }}</label>
                            <input class="form-control" type="text" name="builder_address" id="builder_address" value="{{ old('builder_address', $boatRegistration->builder_address) }}">
                            @if($errors->has('builder_address'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('builder_address') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.builder_address_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="intended_operation">{{ trans('cruds.boatRegistration.fields.intended_operation') }}</label>
                            <input class="form-control" type="text" name="intended_operation" id="intended_operation" value="{{ old('intended_operation', $boatRegistration->intended_operation) }}">
                            @if($errors->has('intended_operation'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('intended_operation') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.intended_operation_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="boat_length">{{ trans('cruds.boatRegistration.fields.boat_length') }}</label>
                            <input class="form-control" type="text" name="boat_length" id="boat_length" value="{{ old('boat_length', $boatRegistration->boat_length) }}">
                            @if($errors->has('boat_length'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('boat_length') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.boat_length_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="boat_beam">{{ trans('cruds.boatRegistration.fields.boat_beam') }}</label>
                            <input class="form-control" type="text" name="boat_beam" id="boat_beam" value="{{ old('boat_beam', $boatRegistration->boat_beam) }}">
                            @if($errors->has('boat_beam'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('boat_beam') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.boat_beam_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="registration_number">{{ trans('cruds.boatRegistration.fields.registration_number') }}</label>
                            <input class="form-control" type="text" name="registration_number" id="registration_number" value="{{ old('registration_number', $boatRegistration->registration_number) }}">
                            @if($errors->has('registration_number'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('registration_number') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.registration_number_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="propulsion_details">{{ trans('cruds.boatRegistration.fields.propulsion_details') }}</label>
                            <input class="form-control" type="text" name="propulsion_details" id="propulsion_details" value="{{ old('propulsion_details', $boatRegistration->propulsion_details) }}">
                            @if($errors->has('propulsion_details'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('propulsion_details') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.propulsion_details_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="engine_output">{{ trans('cruds.boatRegistration.fields.engine_output') }}</label>
                            <input class="form-control" type="text" name="engine_output" id="engine_output" value="{{ old('engine_output', $boatRegistration->engine_output) }}">
                            @if($errors->has('engine_output'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('engine_output') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.engine_output_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('cruds.boatRegistration.fields.engine_fuel') }}</label>
                            <select class="form-control" name="engine_fuel" id="engine_fuel">
                                <option value disabled {{ old('engine_fuel', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                                @foreach(App\Models\BoatRegistration::ENGINE_FUEL_SELECT as $key => $label)
                                    <option value="{{ $key }}" {{ old('engine_fuel', $boatRegistration->engine_fuel) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('engine_fuel'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('engine_fuel') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.engine_fuel_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="engine_manufacturer">{{ trans('cruds.boatRegistration.fields.engine_manufacturer') }}</label>
                            <input class="form-control" type="text" name="engine_manufacturer" id="engine_manufacturer" value="{{ old('engine_manufacturer', $boatRegistration->engine_manufacturer) }}">
                            @if($errors->has('engine_manufacturer'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('engine_manufacturer') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.engine_manufacturer_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="engine_type">{{ trans('cruds.boatRegistration.fields.engine_type') }}</label>
                            <input class="form-control" type="text" name="engine_type" id="engine_type" value="{{ old('engine_type', $boatRegistration->engine_type) }}">
                            @if($errors->has('engine_type'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('engine_type') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.engine_type_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="number_of_engine">{{ trans('cruds.boatRegistration.fields.number_of_engine') }}</label>
                            <input class="form-control" type="text" name="number_of_engine" id="number_of_engine" value="{{ old('number_of_engine', $boatRegistration->number_of_engine) }}">
                            @if($errors->has('number_of_engine'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('number_of_engine') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.number_of_engine_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="serial_number">{{ trans('cruds.boatRegistration.fields.serial_number') }}</label>
                            <input class="form-control" type="text" name="serial_number" id="serial_number" value="{{ old('serial_number', $boatRegistration->serial_number) }}">
                            @if($errors->has('serial_number'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('serial_number') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.serial_number_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label class="required" for="boat_purposes">{{ trans('cruds.boatRegistration.fields.boat_purposes') }}</label>
                            <input class="form-control" type="text" name="boat_purposes" id="boat_purposes" value="{{ old('boat_purposes', $boatRegistration->boat_purposes) }}" required>
                            @if($errors->has('boat_purposes'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('boat_purposes') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.boat_purposes_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="obm_tools">{{ trans('cruds.boatRegistration.fields.obm_tools') }}</label>
                            <input class="form-control" type="text" name="obm_tools" id="obm_tools" value="{{ old('obm_tools', $boatRegistration->obm_tools) }}">
                            @if($errors->has('obm_tools'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('obm_tools') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.obm_tools_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="safety_gear">{{ trans('cruds.boatRegistration.fields.safety_gear') }}</label>
                            <input class="form-control" type="text" name="safety_gear" id="safety_gear" value="{{ old('safety_gear', $boatRegistration->safety_gear) }}">
                            @if($errors->has('safety_gear'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('safety_gear') }}
                                </div>
                            @endif
                            <span class="help-block">{{ trans('cruds.boatRegistration.fields.safety_gear_helper') }}</span>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-danger" type="submit">
                                {{ trans('global.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection