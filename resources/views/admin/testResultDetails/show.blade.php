@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.testResultDetail.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-result-details.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultDetail.fields.id') }}
                        </th>
                        <td>
                            {{ $testResultDetail->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultDetail.fields.test_result') }}
                        </th>
                        <td>
                            {{ $testResultDetail->test_result->result_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultDetail.fields.parameter') }}
                        </th>
                        <td>
                            {{ $testResultDetail->parameter->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultDetail.fields.result_value') }}
                        </th>
                        <td>
                            {{ $testResultDetail->result_value }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultDetail.fields.remarks') }}
                        </th>
                        <td>
                            {{ $testResultDetail->remarks }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-result-details.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection