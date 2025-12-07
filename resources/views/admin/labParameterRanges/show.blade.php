@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.labParameterRange.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.lab-parameter-ranges.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.labParameterRange.fields.id') }}
                        </th>
                        <td>
                            {{ $labParameterRange->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labParameterRange.fields.parameter') }}
                        </th>
                        <td>
                            {{ $labParameterRange->parameter->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labParameterRange.fields.gender') }}
                        </th>
                        <td>
                            {{ App\Models\LabParameterRange::GENDER_SELECT[$labParameterRange->gender] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labParameterRange.fields.min_value') }}
                        </th>
                        <td>
                            {{ $labParameterRange->min_value }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labParameterRange.fields.max_value') }}
                        </th>
                        <td>
                            {{ $labParameterRange->max_value }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.lab-parameter-ranges.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection