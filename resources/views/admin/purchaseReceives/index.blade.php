@extends('layouts.admin')
@section('content')
@can('purchase_receife_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.purchase-receives.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.purchaseReceife.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'PurchaseReceife', 'route' => 'admin.purchase-receives.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.purchaseReceife.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-PurchaseReceife">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.purchase_order') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.receive_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.received_by') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.status') }}
                        </th>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.remarks') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseReceives as $key => $purchaseReceife)
                        <tr data-entry-id="{{ $purchaseReceife->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $purchaseReceife->id ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceife->purchase_order->quantity ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceife->receive_date ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceife->received_by ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\PurchaseReceife::STATUS_SELECT[$purchaseReceife->status] ?? '' }}
                            </td>
                            <td>
                                {{ $purchaseReceife->remarks ?? '' }}
                            </td>
                            <td>
                                @can('purchase_receife_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.purchase-receives.show', $purchaseReceife->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('purchase_receife_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.purchase-receives.edit', $purchaseReceife->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('purchase_receife_delete')
                                    <form action="{{ route('admin.purchase-receives.destroy', $purchaseReceife->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('purchase_receife_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.purchase-receives.massDestroy') }}",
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
  let table = $('.datatable-PurchaseReceife:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection