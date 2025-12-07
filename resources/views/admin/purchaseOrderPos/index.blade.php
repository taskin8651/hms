@extends('layouts.admin')
@section('content')
@can('purchase_order_po_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.purchase-order-pos.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.purchaseOrderPo.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'PurchaseOrderPo', 'route' => 'admin.purchase-order-pos.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.purchaseOrderPo.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-PurchaseOrderPo">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.supplier') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.order_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.expected_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.status') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.remarks') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseOrderPos as $key => $purchaseOrderPo)
                        <tr data-entry-id="{{ $purchaseOrderPo->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $purchaseOrderPo->id ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseOrderPo->supplier->name ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseOrderPo->order_date ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseOrderPo->expected_date ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\PurchaseOrderPo::STATUS_SELECT[$purchaseOrderPo->status] ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseOrderPo->remarks ?? '' }}
                            </td>
                            <td>
                                @can('purchase_order_po_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.purchase-order-pos.show', $purchaseOrderPo->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('purchase_order_po_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.purchase-order-pos.edit', $purchaseOrderPo->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('purchase_order_po_delete')
                                    <form action="{{ route('admin.purchase-order-pos.destroy', $purchaseOrderPo->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('purchase_order_po_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.purchase-order-pos.massDestroy') }}",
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
  let table = $('.datatable-PurchaseOrderPo:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection