@extends('layouts.admin')
@section('content')
@can('purchase_receive_item_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.purchase-receive-items.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.purchaseReceiveItem.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'PurchaseReceiveItem', 'route' => 'admin.purchase-receive-items.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.purchaseReceiveItem.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-PurchaseReceiveItem">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.purchase_receive') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.purchase_order_item') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.item') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.received_qty') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.batch_number') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.expiry_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.mrp') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseReceiveItems as $key => $purchaseReceiveItem)
                        <tr data-entry-id="{{ $purchaseReceiveItem->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $purchaseReceiveItem->id ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceiveItem->purchase_receive->receive_date ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceiveItem->purchase_order_item->quantity ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceiveItem->item->name ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceiveItem->received_qty ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceiveItem->batch_number ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceiveItem->expiry_date ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceiveItem->mrp ?? '' }}
                            </td>
                            <td>
                                @can('purchase_receive_item_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.purchase-receive-items.show', $purchaseReceiveItem->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('purchase_receive_item_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.purchase-receive-items.edit', $purchaseReceiveItem->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('purchase_receive_item_delete')
                                    <form action="{{ route('admin.purchase-receive-items.destroy', $purchaseReceiveItem->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('purchase_receive_item_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.purchase-receive-items.massDestroy') }}",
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
  let table = $('.datatable-PurchaseReceiveItem:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection