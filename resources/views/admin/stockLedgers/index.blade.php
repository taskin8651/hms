@extends('layouts.admin')
@section('content')
@can('stock_ledger_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.stock-ledgers.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.stockLedger.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'StockLedger', 'route' => 'admin.stock-ledgers.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.stockLedger.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-StockLedger">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.item') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.transaction_type') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.reference_type') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.reference') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.qty') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.balance_qty') }}
                        </th>
                        <th>
                            {{ trans('cruds.stockLedger.fields.date') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockLedgers as $key => $stockLedger)
                        <tr data-entry-id="{{ $stockLedger->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $stockLedger->id ?? '' }}
                            </td>
                            <td>
                                {{ $stockLedger->item->name ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\StockLedger::TRANSACTION_TYPE_SELECT[$stockLedger->transaction_type] ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\StockLedger::REFERENCE_TYPE_SELECT[$stockLedger->reference_type] ?? '' }}
                            </td>
                            <td>
                                {{ $stockLedger->reference ?? '' }}
                            </td>
                            <td>
                                {{ $stockLedger->qty ?? '' }}
                            </td>
                            <td>
                                {{ $stockLedger->balance_qty ?? '' }}
                            </td>
                            <td>
                                {{ $stockLedger->date ?? '' }}
                            </td>
                            <td>
                                @can('stock_ledger_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.stock-ledgers.show', $stockLedger->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('stock_ledger_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.stock-ledgers.edit', $stockLedger->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('stock_ledger_delete')
                                    <form action="{{ route('admin.stock-ledgers.destroy', $stockLedger->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('stock_ledger_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.stock-ledgers.massDestroy') }}",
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
  let table = $('.datatable-StockLedger:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection