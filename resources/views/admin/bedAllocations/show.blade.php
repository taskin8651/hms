@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.bedAllocation.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.bed-allocations.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.bedAllocation.fields.id') }}
                        </th>
                        <td>
                            {{ $bedAllocation->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.bedAllocation.fields.admission') }}
                        </th>
                        <td>
                            {{ $bedAllocation->admission->admission_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.bedAllocation.fields.bed') }}
                        </th>
                        <td>
                            {{ $bedAllocation->bed->bed_number ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.bedAllocation.fields.allocated_at') }}
                        </th>
                        <td>
                            {{ $bedAllocation->allocated_at }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.bedAllocation.fields.released_at') }}
                        </th>
                        <td>
                            {{ $bedAllocation->released_at }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.bed-allocations.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection