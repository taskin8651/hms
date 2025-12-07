@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.bed.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.beds.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.bed.fields.id') }}
                        </th>
                        <td>
                            {{ $bed->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.bed.fields.room') }}
                        </th>
                        <td>
                            {{ $bed->room->room_number ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.bed.fields.bed_number') }}
                        </th>
                        <td>
                            {{ $bed->bed_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.bed.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\Bed::STATUS_SELECT[$bed->status] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.beds.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection