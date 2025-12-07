@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.prescriptionMedicine.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.prescription-medicines.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.id') }}
                        </th>
                        <td>
                            {{ $prescriptionMedicine->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.prescription') }}
                        </th>
                        <td>
                            {{ $prescriptionMedicine->prescription->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.medicine_name') }}
                        </th>
                        <td>
                            {{ $prescriptionMedicine->medicine_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.dose') }}
                        </th>
                        <td>
                            {{ $prescriptionMedicine->dose }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.frequency') }}
                        </th>
                        <td>
                            {{ $prescriptionMedicine->frequency }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.duration') }}
                        </th>
                        <td>
                            {{ $prescriptionMedicine->duration }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.prescriptionMedicine.fields.instructions') }}
                        </th>
                        <td>
                            {{ $prescriptionMedicine->instructions }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.prescription-medicines.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection