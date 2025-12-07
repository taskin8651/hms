@extends('layouts.admin')
@section('content')
@can('advance_payment_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.advance-payments.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.advancePayment.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'AdvancePayment', 'route' => 'admin.advance-payments.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.advancePayment.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-AdvancePayment">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.advancePayment.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.advancePayment.fields.patient') }}
                        </th>
                        <th>
                            {{ trans('cruds.advancePayment.fields.ipd') }}
                        </th>
                        <th>
                            {{ trans('cruds.advancePayment.fields.amount') }}
                        </th>
                        <th>
                            {{ trans('cruds.advancePayment.fields.payment_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.advancePayment.fields.payment_method') }}
                        </th>
                        <th>
                            {{ trans('cruds.advancePayment.fields.remarks') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($advancePayments as $key => $advancePayment)
                        <tr data-entry-id="{{ $advancePayment->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $advancePayment->id ?? '' }}
                            </td>
                            <td>
                                {{ $advancePayment->patient->patient_uid ?? '' }}
                            </td>
                            <td>
                                {{ $advancePayment->ipd->admission_date ?? '' }}
                            </td>
                            <td>
                                {{ $advancePayment->amount ?? '' }}
                            </td>
                            <td>
                                {{ $advancePayment->payment_date ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\AdvancePayment::PAYMENT_METHOD_SELECT[$advancePayment->payment_method] ?? '' }}
                            </td>
                            <td>
                                {{ $advancePayment->remarks ?? '' }}
                            </td>
                            <td>
                                @can('advance_payment_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.advance-payments.show', $advancePayment->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('advance_payment_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.advance-payments.edit', $advancePayment->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('advance_payment_delete')
                                    <form action="{{ route('admin.advance-payments.destroy', $advancePayment->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('advance_payment_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.advance-payments.massDestroy') }}",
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
  let table = $('.datatable-AdvancePayment:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection