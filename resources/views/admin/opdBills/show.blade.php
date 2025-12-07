@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.opdBill.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.opd-bills.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.id') }}
                        </th>
                        <td>
                            {{ $opdBill->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.opd') }}
                        </th>
                        <td>
                            {{ $opdBill->opd->visit_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.patient') }}
                        </th>
                        <td>
                            {{ $opdBill->patient->patient_uid ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.bill_date') }}
                        </th>
                        <td>
                            {{ $opdBill->bill_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.total_amount') }}
                        </th>
                        <td>
                            {{ $opdBill->total_amount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.discount') }}
                        </th>
                        <td>
                            {{ $opdBill->discount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.paid_amount') }}
                        </th>
                        <td>
                            {{ $opdBill->paid_amount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.payment_method') }}
                        </th>
                        <td>
                            {{ App\Models\OpdBill::PAYMENT_METHOD_SELECT[$opdBill->payment_method] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.opdBill.fields.notes') }}
                        </th>
                        <td>
                            {{ $opdBill->notes }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.opd-bills.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection