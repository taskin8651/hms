@extends('layouts.admin')
@section('content')
@can('lab_parameter_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.lab-parameters.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.labParameter.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'LabParameter', 'route' => 'admin.lab-parameters.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.labParameter.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-LabParameter">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.labParameter.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.labParameter.fields.test') }}
                        </th>
                        <th>
                            {{ trans('cruds.labParameter.fields.name') }}
                        </th>
                        <th>
                            {{ trans('cruds.labParameter.fields.unit') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($labParameters as $key => $labParameter)
                        <tr data-entry-id="{{ $labParameter->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $labParameter->id ?? '' }}
                            </td>
                            <td>
                                {{ $labParameter->test->name ?? '' }}
                            </td>
                            <td>
                                {{ $labParameter->name ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\LabParameter::UNIT_SELECT[$labParameter->unit] ?? '' }}
                            </td>
                            <td>
                                @can('lab_parameter_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.lab-parameters.show', $labParameter->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('lab_parameter_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.lab-parameters.edit', $labParameter->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('lab_parameter_delete')
                                    <form action="{{ route('admin.lab-parameters.destroy', $labParameter->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('lab_parameter_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.lab-parameters.massDestroy') }}",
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
  let table = $('.datatable-LabParameter:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection