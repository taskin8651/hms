@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.testResultEntry.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-result-entries.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultEntry.fields.id') }}
                        </th>
                        <td>
                            {{ $testResultEntry->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultEntry.fields.test_order_item') }}
                        </th>
                        <td>
                            {{ $testResultEntry->test_order_item->price ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultEntry.fields.result_date') }}
                        </th>
                        <td>
                            {{ $testResultEntry->result_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.testResultEntry.fields.notes') }}
                        </th>
                        <td>
                            {{ $testResultEntry->notes }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.test-result-entries.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection