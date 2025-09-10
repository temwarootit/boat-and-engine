@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.damageBoatDetail.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.damage-boat-details.update", [$damageBoatDetail->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="owner_fullname">{{ trans('cruds.damageBoatDetail.fields.owner_fullname') }}</label>
                <input class="form-control {{ $errors->has('owner_fullname') ? 'is-invalid' : '' }}" type="text" name="owner_fullname" id="owner_fullname" value="{{ old('owner_fullname', $damageBoatDetail->owner_fullname) }}" required>
                @if($errors->has('owner_fullname'))
                    <span class="text-danger">{{ $errors->first('owner_fullname') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.damageBoatDetail.fields.owner_fullname_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="owner_island">{{ trans('cruds.damageBoatDetail.fields.owner_island') }}</label>
                <input class="form-control {{ $errors->has('owner_island') ? 'is-invalid' : '' }}" type="text" name="owner_island" id="owner_island" value="{{ old('owner_island', $damageBoatDetail->owner_island) }}" required>
                @if($errors->has('owner_island'))
                    <span class="text-danger">{{ $errors->first('owner_island') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.damageBoatDetail.fields.owner_island_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="village">{{ trans('cruds.damageBoatDetail.fields.village') }}</label>
                <input class="form-control {{ $errors->has('village') ? 'is-invalid' : '' }}" type="text" name="village" id="village" value="{{ old('village', $damageBoatDetail->village) }}">
                @if($errors->has('village'))
                    <span class="text-danger">{{ $errors->first('village') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.damageBoatDetail.fields.village_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="fa_ro_name">{{ trans('cruds.damageBoatDetail.fields.fa_ro_name') }}</label>
                <input class="form-control {{ $errors->has('fa_ro_name') ? 'is-invalid' : '' }}" type="text" name="fa_ro_name" id="fa_ro_name" value="{{ old('fa_ro_name', $damageBoatDetail->fa_ro_name) }}" required>
                @if($errors->has('fa_ro_name'))
                    <span class="text-danger">{{ $errors->first('fa_ro_name') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.damageBoatDetail.fields.fa_ro_name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date_today">{{ trans('cruds.damageBoatDetail.fields.date_today') }}</label>
                <input class="form-control date {{ $errors->has('date_today') ? 'is-invalid' : '' }}" type="text" name="date_today" id="date_today" value="{{ old('date_today', $damageBoatDetail->date_today) }}">
                @if($errors->has('date_today'))
                    <span class="text-danger">{{ $errors->first('date_today') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.damageBoatDetail.fields.date_today_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="owner_phone_number">{{ trans('cruds.damageBoatDetail.fields.owner_phone_number') }}</label>
                <input class="form-control {{ $errors->has('owner_phone_number') ? 'is-invalid' : '' }}" type="text" name="owner_phone_number" id="owner_phone_number" value="{{ old('owner_phone_number', $damageBoatDetail->owner_phone_number) }}">
                @if($errors->has('owner_phone_number'))
                    <span class="text-danger">{{ $errors->first('owner_phone_number') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.damageBoatDetail.fields.owner_phone_number_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection