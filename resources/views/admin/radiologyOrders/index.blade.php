@extends('layouts.admin')
@section('content')
@can('radiology_order_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.radiology-orders.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.radiologyOrder.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'RadiologyOrder', 'route' => 'admin.radiology-orders.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.radiologyOrder.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-RadiologyOrder">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.patient') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.doctor') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.order_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.status') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($radiologyOrders as $key => $radiologyOrder)
                        <tr data-entry-id="{{ $radiologyOrder->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $radiologyOrder->id ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyOrder->patient->patient_uid ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyOrder->doctor->name ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyOrder->order_date ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\RadiologyOrder::STATUS_SELECT[$radiologyOrder->status] ?? '' }}
                            </td>
                            <td>
                                @can('radiology_order_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.radiology-orders.show', $radiologyOrder->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('radiology_order_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.radiology-orders.edit', $radiologyOrder->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('radiology_order_delete')
                                    <form action="{{ route('admin.radiology-orders.destroy', $radiologyOrder->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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



@endsection
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('radiology_order_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.radiology-orders.massDestroy') }}",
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
  let table = $('.datatable-RadiologyOrder:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection