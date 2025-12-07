@extends('layouts.admin')
@section('content')
@can('inventory_item_return_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.inventory-item-returns.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.inventoryItemReturn.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'InventoryItemReturn', 'route' => 'admin.inventory-item-returns.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.inventoryItemReturn.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-InventoryItemReturn">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.item_issue') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.returned_qty') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.returned_by') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.return_date') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventoryItemReturns as $key => $inventoryItemReturn)
                        <tr data-entry-id="{{ $inventoryItemReturn->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $inventoryItemReturn->id ?? '' }}
                            </td>
                            <td>
                                {{ $inventoryItemReturn->item_issue->issue_date ?? '' }}
                            </td>
                            <td>
                                {{ $inventoryItemReturn->returned_qty ?? '' }}
                            </td>
                            <td>
                                {{ $inventoryItemReturn->returned_by->name ?? '' }}
                            </td>
                            <td>
                                {{ $inventoryItemReturn->return_date ?? '' }}
                            </td>
                            <td>
                                @can('inventory_item_return_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.inventory-item-returns.show', $inventoryItemReturn->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('inventory_item_return_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.inventory-item-returns.edit', $inventoryItemReturn->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('inventory_item_return_delete')
                                    <form action="{{ route('admin.inventory-item-returns.destroy', $inventoryItemReturn->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('inventory_item_return_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.inventory-item-returns.massDestroy') }}",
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
  let table = $('.datatable-InventoryItemReturn:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection