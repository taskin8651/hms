@extends('layouts.admin')
@section('content')
@can('test_order_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.test-orders.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.testOrder.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'TestOrder', 'route' => 'admin.test-orders.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.testOrder.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-TestOrder">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.testOrder.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.testOrder.fields.patient') }}
                        </th>
                        <th>
                            {{ trans('cruds.testOrder.fields.doctor') }}
                        </th>
                        <th>
                            {{ trans('cruds.testOrder.fields.order_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.testOrder.fields.status') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($testOrders as $key => $testOrder)
                        <tr data-entry-id="{{ $testOrder->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $testOrder->id ?? '' }}
                            </td>
                            <td>
                                {{ $testOrder->patient->patient_uid ?? '' }}
                            </td>
                            <td>
                                {{ $testOrder->doctor->name ?? '' }}
                            </td>
                            <td>
                                {{ $testOrder->order_date ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\TestOrder::STATUS_SELECT[$testOrder->status] ?? '' }}
                            </td>
                            <td>
                                @can('test_order_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.test-orders.show', $testOrder->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('test_order_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.test-orders.edit', $testOrder->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('test_order_delete')
                                    <form action="{{ route('admin.test-orders.destroy', $testOrder->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('test_order_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.test-orders.massDestroy') }}",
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
  let table = $('.datatable-TestOrder:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection