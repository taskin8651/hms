@extends('layouts.admin')
@section('content')
@can('ipd_bill_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.ipd-bills.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.ipdBill.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'IpdBill', 'route' => 'admin.ipd-bills.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.ipdBill.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-IpdBill">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.ipd') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.patient') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.bill_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.total_amount') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.discount') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.paid_amount') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.payment_method') }}
                        </th>
                        <th>
                            {{ trans('cruds.ipdBill.fields.notes') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ipdBills as $key => $ipdBill)
                        <tr data-entry-id="{{ $ipdBill->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $ipdBill->id ?? '' }}
                            </td>
                            <td>
                                {{ $ipdBill->ipd->admission_date ?? '' }}
                            </td>
                            <td>
                                {{ $ipdBill->patient->patient_uid ?? '' }}
                            </td>
                            <td>
                                {{ $ipdBill->bill_date ?? '' }}
                            </td>
                            <td>
                                {{ $ipdBill->total_amount ?? '' }}
                            </td>
                            <td>
                                {{ $ipdBill->discount ?? '' }}
                            </td>
                            <td>
                                {{ $ipdBill->paid_amount ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\IpdBill::PAYMENT_METHOD_SELECT[$ipdBill->payment_method] ?? '' }}
                            </td>
                            <td>
                                {{ $ipdBill->notes ?? '' }}
                            </td>
                            <td>
                                @can('ipd_bill_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.ipd-bills.show', $ipdBill->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('ipd_bill_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.ipd-bills.edit', $ipdBill->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('ipd_bill_delete')
                                    <form action="{{ route('admin.ipd-bills.destroy', $ipdBill->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('ipd_bill_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.ipd-bills.massDestroy') }}",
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
  let table = $('.datatable-IpdBill:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection