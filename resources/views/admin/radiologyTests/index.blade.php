@extends('layouts.admin')
@section('content')
@can('radiology_test_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.radiology-tests.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.radiologyTest.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'RadiologyTest', 'route' => 'admin.radiology-tests.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.radiologyTest.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-RadiologyTest">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.category') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.name') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.code') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.price') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.modality') }}
                        </th>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.instructions') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($radiologyTests as $key => $radiologyTest)
                        <tr data-entry-id="{{ $radiologyTest->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $radiologyTest->id ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyTest->category->name ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyTest->name ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyTest->code ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyTest->price ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\RadiologyTest::MODALITY_SELECT[$radiologyTest->modality] ?? '' }}
                            </td>
                            <td>
                                {{ $radiologyTest->instructions ?? '' }}
                            </td>
                            <td>
                                @can('radiology_test_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.radiology-tests.show', $radiologyTest->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('radiology_test_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.radiology-tests.edit', $radiologyTest->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('radiology_test_delete')
                                    <form action="{{ route('admin.radiology-tests.destroy', $radiologyTest->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('radiology_test_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.radiology-tests.massDestroy') }}",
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
  let table = $('.datatable-RadiologyTest:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection