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
                      <th>Prescription Medicine</th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prescriptionMedicines as $prescriptionMedicine)
                        <tr data-entry-id="{{ $prescriptionMedicine->id }}">
                            <td></td>
                            <td>{{ $prescriptionMedicine->id ?? '' }}</td>
                            <td>
    @php
        $prescription = $prescriptionMedicine->prescription;
        $visit = $prescription->visit ?? null;
        $patient = $visit->patient ?? null;
    @endphp

    @if($prescription)
        <strong>{{ $prescription->name ?? '-' }}</strong><br>
        @if($patient)
            {{ $patient->first_name ?? '-' }} (UID: {{ $patient->patient_uid ?? '-' }})<br>
            <small>Visit: {{ $visit->visit_date ?? '-' }}</small>
        @else
            <em>No Patient Info</em>
        @endif
    @else
        <em>No Prescription Info</em>
    @endif
</td>

                            <td>
    @php
        $medicines = json_decode($prescriptionMedicine->medicines_json, true);
    @endphp

    @if(is_array($medicines) && count($medicines))
        <table class="table table-sm table-bordered mb-0" style="width:100%; font-size: 0.9em;">
            <thead>
                <tr>
                    <th>Medicine Name</th>
                    <th>Dose</th>
                    <th>Frequency</th>
                    <th>Duration</th>
                    <th>Instructions</th>
                </tr>
            </thead>
            <tbody>
                @foreach(array_slice($medicines, 0, 3) as $med)
                    <tr>
                        <td>{{ $med['medicine_name'] ?? '-' }}</td>
                        <td>{{ $med['dose'] ?? '-' }}</td>
                        <td>{{ $med['frequency'] ?? '-' }}</td>
                        <td>{{ $med['duration'] ?? '-' }}</td>
                        <td>{{ $med['instructions'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(count($medicines) > 3)
            <a href="javascript:void(0);" class="view-more" onclick="this.nextElementSibling.style.display='table'; this.style.display='none';">
                View More ({{ count($medicines) - 3 }})
            </a>

            <table class="table table-sm table-bordered mb-0" style="width:100%; font-size: 0.9em; display:none;">
                <tbody>
                    @foreach(array_slice($medicines, 3) as $med)
                        <tr>
                            <td>{{ $med['medicine_name'] ?? '-' }}</td>
                            <td>{{ $med['dose'] ?? '-' }}</td>
                            <td>{{ $med['frequency'] ?? '-' }}</td>
                            <td>{{ $med['duration'] ?? '-' }}</td>
                            <td>{{ $med['instructions'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @else
        -
    @endif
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