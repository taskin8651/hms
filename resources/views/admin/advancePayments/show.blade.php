@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.advancePayment.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.advance-payments.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.advancePayment.fields.id') }}
                        </th>
                        <td>
                            {{ $advancePayment->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.advancePayment.fields.patient') }}
                        </th>
                        <td>
                            {{ $advancePayment->patient->patient_uid ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.advancePayment.fields.ipd') }}
                        </th>
                        <td>
                            {{ $advancePayment->ipd->admission_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.advancePayment.fields.amount') }}
                        </th>
                        <td>
                            {{ $advancePayment->amount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.advancePayment.fields.payment_date') }}
                        </th>
                        <td>
                            {{ $advancePayment->payment_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.advancePayment.fields.payment_method') }}
                        </th>
                        <td>
                            {{ App\Models\AdvancePayment::PAYMENT_METHOD_SELECT[$advancePayment->payment_method] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.advancePayment.fields.remarks') }}
                        </th>
                        <td>
                            {{ $advancePayment->remarks }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.advance-payments.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection