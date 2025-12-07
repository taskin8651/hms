@extends('layouts.admin')
@section('content')
@can('billing_item_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.billing-items.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.billingItem.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'BillingItem', 'route' => 'admin.billing-items.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.billingItem.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-BillingItem">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.billingItem.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.billingItem.fields.name') }}
                        </th>
                        <th>
                            {{ trans('cruds.billingItem.fields.description') }}
                        </th>
                        <th>
                            {{ trans('cruds.billingItem.fields.charge_type') }}
                        </th>
                        <th>
                            {{ trans('cruds.billingItem.fields.price') }}
                        </th>
                        <th>
                            {{ trans('cruds.billingItem.fields.status') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($billingItems as $key => $billingItem)
                        <tr data-entry-id="{{ $billingItem->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $billingItem->id ?? '' }}
                            </td>
                            <td>
                                {{ $billingItem->name ?? '' }}
                            </td>
                            <td>
                                {{ $billingItem->description ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\BillingItem::CHARGE_TYPE_SELECT[$billingItem->charge_type] ?? '' }}
                            </td>
                            <td>
                                {{ $billingItem->price ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\BillingItem::STATUS_SELECT[$billingItem->status] ?? '' }}
                            </td>
                            <td>
                                @can('billing_item_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.billing-items.show', $billingItem->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('billing_item_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.billing-items.edit', $billingItem->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('billing_item_delete')
                                    <form action="{{ route('admin.billing-items.destroy', $billingItem->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('billing_item_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.billing-items.massDestroy') }}",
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
  let table = $('.datatable-BillingItem:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection