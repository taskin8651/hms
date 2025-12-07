@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.ipdBill.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.ipd-bills.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.id') }}
                        </th>
                        <td>
                            {{ $ipdBill->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.ipd') }}
                        </th>
                        <td>
                            {{ $ipdBill->ipd->admission_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.patient') }}
                        </th>
                        <td>
                            {{ $ipdBill->patient->patient_uid ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.bill_date') }}
                        </th>
                        <td>
                            {{ $ipdBill->bill_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.total_amount') }}
                        </th>
                        <td>
                            {{ $ipdBill->total_amount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.discount') }}
                        </th>
                        <td>
                            {{ $ipdBill->discount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.paid_amount') }}
                        </th>
                        <td>
                            {{ $ipdBill->paid_amount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.payment_method') }}
                        </th>
                        <td>
                            {{ App\Models\IpdBill::PAYMENT_METHOD_SELECT[$ipdBill->payment_method] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBill.fields.notes') }}
                        </th>
                        <td>
                            {{ $ipdBill->notes }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.ipd-bills.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection