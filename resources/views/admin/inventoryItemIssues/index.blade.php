@extends('layouts.admin')
@section('content')
@can('inventory_item_issue_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.inventory-item-issues.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.inventoryItemIssue.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'InventoryItemIssue', 'route' => 'admin.inventory-item-issues.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.inventoryItemIssue.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-InventoryItemIssue">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.issue_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.issued_to') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.issued_by') }}
                        </th>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.remarks') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventoryItemIssues as $key => $inventoryItemIssue)
                        <tr data-entry-id="{{ $inventoryItemIssue->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $inventoryItemIssue->id ?? '' }}
                            </td>
                            <td>
                                {{ $inventoryItemIssue->issue_date ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\InventoryItemIssue::ISSUED_TO_SELECT[$inventoryItemIssue->issued_to] ?? '' }}
                            </td>
                            <td>
                                {{ $inventoryItemIssue->issued_by->name ?? '' }}
                            </td>
                            <td>
                                {{ $inventoryItemIssue->remarks ?? '' }}
                            </td>
                            <td>
                                @can('inventory_item_issue_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.inventory-item-issues.show', $inventoryItemIssue->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('inventory_item_issue_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.inventory-item-issues.edit', $inventoryItemIssue->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('inventory_item_issue_delete')
                                    <form action="{{ route('admin.inventory-item-issues.destroy', $inventoryItemIssue->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('inventory_item_issue_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.inventory-item-issues.massDestroy') }}",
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
  let table = $('.datatable-InventoryItemIssue:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection