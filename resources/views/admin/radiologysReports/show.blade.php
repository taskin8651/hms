@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.radiologysReport.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiologys-reports.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologysReport.fields.id') }}
                        </th>
                        <td>
                            {{ $radiologysReport->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologysReport.fields.order_item') }}
                        </th>
                        <td>
                            {{ $radiologysReport->order_item->order_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologysReport.fields.report_date') }}
                        </th>
                        <td>
                            {{ $radiologysReport->report_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologysReport.fields.radiologist') }}
                        </th>
                        <td>
                            {{ $radiologysReport->radiologist->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologysReport.fields.impression') }}
                        </th>
                        <td>
                            {{ $radiologysReport->impression }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologysReport.fields.findings') }}
                        </th>
                        <td>
                            {{ $radiologysReport->findings }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologysReport.fields.recommendations') }}
                        </th>
                        <td>
                            {{ $radiologysReport->recommendations }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiologys-reports.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection