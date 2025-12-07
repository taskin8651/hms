@extends('layouts.admin')
@section('content')
@can('stock_purchase_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.stock-purchases.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.stockPurchase.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'StockPurchase', 'route' => 'admin.stock-purchases.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.stockPurchase.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-StockPurchase">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.stockPurchase.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchase.fields.invoice_no') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchase.fields.supplier_name') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchase.fields.purchase_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchase.fields.total_amount') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchase.fields.notes') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockPurchases as $key => $stockPurchase)
                        <tr data-entry-id="{{ $stockPurchase->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $stockPurchase->id ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchase->invoice_no ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchase->supplier_name ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchase->purchase_date ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchase->total_amount ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchase->notes ?? '' }}
                            </td>
                            <td>
                                @can('stock_purchase_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.stock-purchases.show', $stockPurchase->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('stock_purchase_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.stock-purchases.edit', $stockPurchase->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('stock_purchase_delete')
                                    <form action="{{ route('admin.stock-purchases.destroy', $stockPurchase->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('stock_purchase_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.stock-purchases.massDestroy') }}",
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
  let table = $('.datatable-StockPurchase:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection