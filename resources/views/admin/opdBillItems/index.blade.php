@extends('layouts.admin')
@section('content')
@can('opd_bill_item_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.opd-bill-items.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.opdBillItem.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'OpdBillItem', 'route' => 'admin.opd-bill-items.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.opdBillItem.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-OpdBillItem">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.opdBillItem.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.opdBillItem.fields.opd_bill') }}
                        </th>
                        <th>
                            {{ trans('cruds.opdBillItem.fields.billing_item') }}
                        </th>
                        <th>
                            {{ trans('cruds.opdBillItem.fields.quantity') }}
                        </th>
                        <th>
                            {{ trans('cruds.opdBillItem.fields.price') }}
                        </th>
                        <th>
                            {{ trans('cruds.opdBillItem.fields.total') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($opdBillItems as $key => $opdBillItem)
                        <tr data-entry-id="{{ $opdBillItem->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $opdBillItem->id ?? '' }}
                            </td>
                            <td>
                                {{ $opdBillItem->opd_bill->bill_date ?? '' }}
                            </td>
                            <td>
                                {{ $opdBillItem->billing_item->name ?? '' }}
                            </td>
                            <td>
                                {{ $opdBillItem->quantity ?? '' }}
                            </td>
                            <td>
                                {{ $opdBillItem->price ?? '' }}
                            </td>
                            <td>
                                {{ $opdBillItem->total ?? '' }}
                            </td>
                            <td>
                                @can('opd_bill_item_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.opd-bill-items.show', $opdBillItem->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('opd_bill_item_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.opd-bill-items.edit', $opdBillItem->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('opd_bill_item_delete')
                                    <form action="{{ route('admin.opd-bill-items.destroy', $opdBillItem->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('opd_bill_item_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.opd-bill-items.massDestroy') }}",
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
  let table = $('.datatable-OpdBillItem:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection