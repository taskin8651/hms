@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.admission.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.admissions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.admission.fields.id') }}
                        </th>
                        <td>
                            {{ $admission->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.admission.fields.patient') }}
                        </th>
                        <td>
                            {{ $admission->patient->patient_uid ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.admission.fields.doctor') }}
                        </th>
                        <td>
                            {{ $admission->doctor->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.admission.fields.admission_date') }}
                        </th>
                        <td>
                            {{ $admission->admission_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.admission.fields.discharge_date') }}
                        </th>
                        <td>
                            {{ $admission->discharge_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.admission.fields.reason') }}
                        </th>
                        <td>
                            {{ $admission->reason }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.admission.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\Admission::STATUS_SELECT[$admission->status] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.admissions.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection