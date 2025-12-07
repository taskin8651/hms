@extends('layouts.admin')
@section('content')
@can('pharmacy_sale_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.pharmacy-sales.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.pharmacySale.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'PharmacySale', 'route' => 'admin.pharmacy-sales.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.pharmacySale.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-PharmacySale">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.sale_no') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.sale_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.patient') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.ipd') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.total_amount') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.discount') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.paid_amount') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.payment_method') }}
                        </th>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.notes') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pharmacySales as $key => $pharmacySale)
                        <tr data-entry-id="{{ $pharmacySale->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $pharmacySale->id ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->sale_no ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->sale_date ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->patient->patient_uid ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->ipd->bill_date ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->total_amount ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->discount ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->paid_amount ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\PharmacySale::PAYMENT_METHOD_SELECT[$pharmacySale->payment_method] ?? '' }}
                            </td>
                            <td>
                                {{ $pharmacySale->notes ?? '' }}
                            </td>
                            <td>
                                @can('pharmacy_sale_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.pharmacy-sales.show', $pharmacySale->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('pharmacy_sale_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.pharmacy-sales.edit', $pharmacySale->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('pharmacy_sale_delete')
                                    <form action="{{ route('admin.pharmacy-sales.destroy', $pharmacySale->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('pharmacy_sale_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.pharmacy-sales.massDestroy') }}",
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
  let table = $('.datatable-PharmacySale:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection