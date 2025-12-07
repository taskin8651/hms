@extends('layouts.admin')
@section('content')
@can('bed_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.beds.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.bed.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'Bed', 'route' => 'admin.beds.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.bed.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-Bed">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.bed.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.bed.fields.room') }}
                        </th>
                        <th>
                            {{ trans('cruds.bed.fields.bed_number') }}
                        </th>
                        <th>
                            {{ trans('cruds.bed.fields.status') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($beds as $key => $bed)
                        <tr data-entry-id="{{ $bed->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $bed->id ?? '' }}
                            </td>
                            <td>
                                {{ $bed->room->room_number ?? '' }}
                            </td>
                            <td>
                                {{ $bed->bed_number ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\Bed::STATUS_SELECT[$bed->status] ?? '' }}
                            </td>
                            <td>
                                @can('bed_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.beds.show', $bed->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('bed_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.beds.edit', $bed->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('bed_delete')
                                    <form action="{{ route('admin.beds.destroy', $bed->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('bed_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.beds.massDestroy') }}",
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
  let table = $('.datatable-Bed:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection