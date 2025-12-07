@extends('layouts.admin')
@section('content')
@can('stock_purchase_item_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.stock-purchase-items.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.stockPurchaseItem.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'StockPurchaseItem', 'route' => 'admin.stock-purchase-items.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.stockPurchaseItem.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-StockPurchaseItem">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.stock_purchase') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.medicine') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.quantity') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.expiry_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.batch_no') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.purchase_price') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.mrp') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockPurchaseItems as $key => $stockPurchaseItem)
                        <tr data-entry-id="{{ $stockPurchaseItem->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $stockPurchaseItem->id ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchaseItem->stock_purchase->invoice_no ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchaseItem->medicine->name ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchaseItem->quantity ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchaseItem->expiry_date ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchaseItem->batch_no ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchaseItem->purchase_price ?? '' }}
                            </td>
                            <td>
                                {{ $stockPurchaseItem->mrp ?? '' }}
                            </td>
                            <td>
                                @can('stock_purchase_item_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.stock-purchase-items.show', $stockPurchaseItem->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('stock_purchase_item_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.stock-purchase-items.edit', $stockPurchaseItem->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('stock_purchase_item_delete')
                                    <form action="{{ route('admin.stock-purchase-items.destroy', $stockPurchaseItem->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('stock_purchase_item_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.stock-purchase-items.massDestroy') }}",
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
  let table = $('.datatable-StockPurchaseItem:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection