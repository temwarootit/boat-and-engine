@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @can('boat_registration_create')
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success" href="{{ route('frontend.boat-registrations.create') }}">
                            {{ trans('global.add') }} {{ trans('cruds.boatRegistration.title_singular') }}
                        </a>
                    </div>
                </div>
            @endcan
            <div class="card">
                <div class="card-header">
                    {{ trans('cruds.boatRegistration.title_singular') }} {{ trans('global.list') }}
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class=" table table-bordered table-striped table-hover datatable datatable-BoatRegistration">
                            <thead>
                                <tr>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.id') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.register_date') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.fa_response_officer') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.island') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.village') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.full_name') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.owner_phone_number') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.owner_address') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_type') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.date_constructed') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.number_of_boat') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.builder_name') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.builder_address') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.intended_operation') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_length') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_beam') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.registration_number') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.propulsion_details') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_output') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_fuel') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_manufacturer') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.engine_type') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.number_of_engine') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.serial_number') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.boat_purposes') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.obm_tools') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.boatRegistration.fields.safety_gear') }}
                                    </th>
                                    <th>
                                        &nbsp;
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($boatRegistrations as $key => $boatRegistration)
                                    <tr data-entry-id="{{ $boatRegistration->id }}">
                                        <td>
                                            {{ $boatRegistration->id ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->register_date ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->fa_response_officer ?? '' }}
                                        </td>
                                        <td>
                                            {{ App\Models\BoatRegistration::ISLAND_SELECT[$boatRegistration->island] ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->village ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->full_name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->owner_phone_number ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->owner_address ?? '' }}
                                        </td>
                                        <td>
                                            {{ App\Models\BoatRegistration::BOAT_TYPE_SELECT[$boatRegistration->boat_type] ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->date_constructed ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->number_of_boat ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->builder_name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->builder_address ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->intended_operation ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->boat_length ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->boat_beam ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->registration_number ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->propulsion_details ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->engine_output ?? '' }}
                                        </td>
                                        <td>
                                            {{ App\Models\BoatRegistration::ENGINE_FUEL_SELECT[$boatRegistration->engine_fuel] ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->engine_manufacturer ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->engine_type ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->number_of_engine ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->serial_number ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->boat_purposes ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->obm_tools ?? '' }}
                                        </td>
                                        <td>
                                            {{ $boatRegistration->safety_gear ?? '' }}
                                        </td>
                                        <td>
                                            @can('boat_registration_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('frontend.boat-registrations.show', $boatRegistration->id) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan

                                            @can('boat_registration_edit')
                                                <a class="btn btn-xs btn-info" href="{{ route('frontend.boat-registrations.edit', $boatRegistration->id) }}">
                                                    {{ trans('global.edit') }}
                                                </a>
                                            @endcan

                                            @can('boat_registration_delete')
                                                <form action="{{ route('frontend.boat-registrations.destroy', $boatRegistration->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
                                                </form>
                                            @endcan

                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('boat_registration_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('frontend.boat-registrations.massDestroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
          return $(entry).data('entry-id')
      });

      if (ids.length === 0) {
        alert('{{ trans('global.datatables.zero_selected') }}')

        return
      }

      if (confirm('{{ trans('global.areYouSure') }}')) {
        $.ajax({
          headers: {'x-csrf-token': _token},
          method: 'POST',
          url: config.url,
          data: { ids: ids, _method: 'DELETE' }})
          .done(function () { location.reload() })
      }
    }
  }
  dtButtons.push(deleteButton)
@endcan

  $.extend(true, $.fn.dataTable.defaults, {
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  });
  let table = $('.datatable-BoatRegistration:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection