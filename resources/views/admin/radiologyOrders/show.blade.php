@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.radiologyOrder.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-orders.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.id') }}
                        </th>
                        <td>
                            {{ $radiologyOrder->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.patient') }}
                        </th>
                        <td>
                            {{ $radiologyOrder->patient->patient_uid ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.doctor') }}
                        </th>
                        <td>
                            {{ $radiologyOrder->doctor->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.order_date') }}
                        </th>
                        <td>
                            {{ $radiologyOrder->order_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrder.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\RadiologyOrder::STATUS_SELECT[$radiologyOrder->status] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-orders.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection