@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @can('damage_boat_detail_create')
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success" href="{{ route('frontend.damage-boat-details.create') }}">
                            {{ trans('global.add') }} {{ trans('cruds.damageBoatDetail.title_singular') }}
                        </a>
                    </div>
                </div>
            @endcan
            <div class="card">
                <div class="card-header">
                    {{ trans('cruds.damageBoatDetail.title_singular') }} {{ trans('global.list') }}
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class=" table table-bordered table-striped table-hover datatable datatable-DamageBoatDetail">
                            <thead>
                                <tr>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.id') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.owner_fullname') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.owner_island') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.village') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.fa_ro_name') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.date_today') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.damageBoatDetail.fields.owner_phone_number') }}
                                    </th>
                                    <th>
                                        &nbsp;
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($damageBoatDetails as $key => $damageBoatDetail)
                                    <tr data-entry-id="{{ $damageBoatDetail->id }}">
                                        <td>
                                            {{ $damageBoatDetail->id ?? '' }}
                                        </td>
                                        <td>
                                            {{ $damageBoatDetail->owner_fullname ?? '' }}
                                        </td>
                                        <td>
                                            {{ $damageBoatDetail->owner_island ?? '' }}
                                        </td>
                                        <td>
                                            {{ $damageBoatDetail->village ?? '' }}
                                        </td>
                                        <td>
                                            {{ $damageBoatDetail->fa_ro_name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $damageBoatDetail->date_today ?? '' }}
                                        </td>
                                        <td>
                                            {{ $damageBoatDetail->owner_phone_number ?? '' }}
                                        </td>
                                        <td>
                                            @can('damage_boat_detail_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('frontend.damage-boat-details.show', $damageBoatDetail->id) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan

                                            @can('damage_boat_detail_edit')
                                                <a class="btn btn-xs btn-info" href="{{ route('frontend.damage-boat-details.edit', $damageBoatDetail->id) }}">
                                                    {{ trans('global.edit') }}
                                                </a>
                                            @endcan

                                            @can('damage_boat_detail_delete')
                                                <form action="{{ route('frontend.damage-boat-details.destroy', $damageBoatDetail->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('damage_boat_detail_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('frontend.damage-boat-details.massDestroy') }}",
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
  let table = $('.datatable-DamageBoatDetail:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection