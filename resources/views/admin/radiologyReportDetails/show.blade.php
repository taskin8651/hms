@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.radiologyReportDetail.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-report-details.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyReportDetail.fields.id') }}
                        </th>
                        <td>
                            {{ $radiologyReportDetail->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyReportDetail.fields.radiology_report') }}
                        </th>
                        <td>
                            {{ $radiologyReportDetail->radiology_report->report_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyReportDetail.fields.title') }}
                        </th>
                        <td>
                            {{ $radiologyReportDetail->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyReportDetail.fields.description') }}
                        </th>
                        <td>
                            {{ $radiologyReportDetail->description }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-report-details.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection