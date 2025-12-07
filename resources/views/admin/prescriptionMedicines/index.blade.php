@extends('layouts.admin')
@section('content')
@can('prescription_medicine_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.prescription-medicines.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.prescriptionMedicine.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'PrescriptionMedicine', 'route' => 'admin.prescription-medicines.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.prescriptionMedicine.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-PrescriptionMedicine">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.prescription') }}
                        </th>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.medicine_name') }}
                        </th>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.dose') }}
                        </th>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.frequency') }}
                        </th>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.duration') }}
                        </th>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.instructions') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prescriptionMedicines as $key => $prescriptionMedicine)
                        <tr data-entry-id="{{ $prescriptionMedicine->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $prescriptionMedicine->id ?? '' }}
                            </td>
                            <td>
                                {{ $prescriptionMedicine->prescription->name ?? '' }}
                            </td>
                            <td>
                                {{ $prescriptionMedicine->medicine_name ?? '' }}
                            </td>
                            <td>
                                {{ $prescriptionMedicine->dose ?? '' }}
                            </td>
                            <td>
                                {{ $prescriptionMedicine->frequency ?? '' }}
                            </td>
                            <td>
                                {{ $prescriptionMedicine->duration ?? '' }}
                            </td>
                            <td>
                                {{ $prescriptionMedicine->instructions ?? '' }}
                            </td>
                            <td>
                                @can('prescription_medicine_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.prescription-medicines.show', $prescriptionMedicine->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('prescription_medicine_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.prescription-medicines.edit', $prescriptionMedicine->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('prescription_medicine_delete')
                                    <form action="{{ route('admin.prescription-medicines.destroy', $prescriptionMedicine->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('prescription_medicine_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.prescription-medicines.massDestroy') }}",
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
  let table = $('.datatable-PrescriptionMedicine:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection