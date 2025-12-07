@extends('layouts.admin')
@section('content')
@can('doctor_round_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.doctor-rounds.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.doctorRound.title_singular') }}
            </a>
            <button class="btn btn-warning" data-toggle="modal" data-target="#csvImportModal">
                {{ trans('global.app_csvImport') }}
            </button>
            @include('csvImport.modal', ['model' => 'DoctorRound', 'route' => 'admin.doctor-rounds.parseCsvImport'])
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.doctorRound.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-DoctorRound">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.doctorRound.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.doctorRound.fields.admission') }}
                        </th>
                        <th>
                            {{ trans('cruds.doctorRound.fields.doctor') }}
                        </th>
                        <th>
                            {{ trans('cruds.doctorRound.fields.round_time') }}
                        </th>
                        <th>
                            {{ trans('cruds.doctorRound.fields.notes') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($doctorRounds as $key => $doctorRound)
                        <tr data-entry-id="{{ $doctorRound->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $doctorRound->id ?? '' }}
                            </td>
                            <td>
                                {{ $doctorRound->admission->admission_date ?? '' }}
                            </td>
                            <td>
                                {{ $doctorRound->doctor->name ?? '' }}
                            </td>
                            <td>
                                {{ $doctorRound->round_time ?? '' }}
                            </td>
                            <td>
                                {{ $doctorRound->notes ?? '' }}
                            </td>
                            <td>
                                @can('doctor_round_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.doctor-rounds.show', $doctorRound->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('doctor_round_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.doctor-rounds.edit', $doctorRound->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('doctor_round_delete')
                                    <form action="{{ route('admin.doctor-rounds.destroy', $doctorRound->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('doctor_round_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.doctor-rounds.massDestroy') }}",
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
  let table = $('.datatable-DoctorRound:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection