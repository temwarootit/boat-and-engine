@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.show') }} {{ trans('cruds.damageBoatDetail.title') }}
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.damage-boat-details.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.id') }}
                                    </th>
                                    <td>
                                        {{ $damageBoatDetail->id }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.owner_fullname') }}
                                    </th>
                                    <td>
                                        {{ $damageBoatDetail->owner_fullname }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.owner_island') }}
                                    </th>
                                    <td>
                                        {{ $damageBoatDetail->owner_island }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.village') }}
                                    </th>
                                    <td>
                                        {{ $damageBoatDetail->village }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.fa_ro_name') }}
                                    </th>
                                    <td>
                                        {{ $damageBoatDetail->fa_ro_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.date_today') }}
                                    </th>
                                    <td>
                                        {{ $damageBoatDetail->date_today }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.owner_phone_number') }}
                                    </th>
                                    <td>
                                        {{ $damageBoatDetail->owner_phone_number }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.damage-boat-details.index') }}">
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