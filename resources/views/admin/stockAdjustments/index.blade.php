@extends('layouts.admin')
@section('content')
@can('stock_adjustment_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.stock-adjustments.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.stockAdjustment.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'StockAdjustment', 'route' => 'admin.stock-adjustments.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.stockAdjustment.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-StockAdjustment">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.medicine') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.type') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.quantity') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.reason') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.adjusted_at') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockAdjustments as $key => $stockAdjustment)
                        <tr data-entry-id="{{ $stockAdjustment->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $stockAdjustment->id ?? '' }}
                            </td>
                            <td>
                                {{ $stockAdjustment->medicine->name ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\StockAdjustment::TYPE_SELECT[$stockAdjustment->type] ?? '' }}
                            </td>
                            <td>
                                {{ $stockAdjustment->quantity ?? '' }}
                            </td>
                            <td>
                                {{ $stockAdjustment->reason ?? '' }}
                            </td>
                            <td>
                                {{ $stockAdjustment->adjusted_at ?? '' }}
                            </td>
                            <td>
                                @can('stock_adjustment_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.stock-adjustments.show', $stockAdjustment->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('stock_adjustment_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.stock-adjustments.edit', $stockAdjustment->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('stock_adjustment_delete')
                                    <form action="{{ route('admin.stock-adjustments.destroy', $stockAdjustment->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('stock_adjustment_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.stock-adjustments.massDestroy') }}",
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
  let table = $('.datatable-StockAdjustment:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection