@extends('layouts.admin')
@section('content')
@can('admission_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.admissions.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.admission.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'Admission', 'route' => 'admin.admissions.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.admission.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-Admission">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.admission.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.admission.fields.patient') }}
                        </th>
                        <th>
                            {{ trans('cruds.admission.fields.doctor') }}
                        </th>
                        <th>
                            {{ trans('cruds.admission.fields.admission_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.admission.fields.discharge_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.admission.fields.reason') }}
                        </th>
                        <th>
                            {{ trans('cruds.admission.fields.status') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admissions as $key => $admission)
                        <tr data-entry-id="{{ $admission->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $admission->id ?? '' }}
                            </td>
                            <td>
                                {{ $admission->patient->patient_uid ?? '' }}
                            </td>
                            <td>
                                {{ $admission->doctor->name ?? '' }}
                            </td>
                            <td>
                                {{ $admission->admission_date ?? '' }}
                            </td>
                            <td>
                                {{ $admission->discharge_date ?? '' }}
                            </td>
                            <td>
                                {{ $admission->reason ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\Admission::STATUS_SELECT[$admission->status] ?? '' }}
                            </td>
                            <td>
                                @can('admission_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.admissions.show', $admission->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('admission_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.admissions.edit', $admission->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('admission_delete')
                                    <form action="{{ route('admin.admissions.destroy', $admission->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('admission_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.admissions.massDestroy') }}",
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
  let table = $('.datatable-Admission:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection