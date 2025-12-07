@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.pharmacySale.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.pharmacy-sales.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.id') }}
                        </th>
                        <td>
                            {{ $pharmacySale->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.sale_no') }}
                        </th>
                        <td>
                            {{ $pharmacySale->sale_no }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.sale_date') }}
                        </th>
                        <td>
                            {{ $pharmacySale->sale_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.patient') }}
                        </th>
                        <td>
                            {{ $pharmacySale->patient->patient_uid ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.ipd') }}
                        </th>
                        <td>
                            {{ $pharmacySale->ipd->bill_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.total_amount') }}
                        </th>
                        <td>
                            {{ $pharmacySale->total_amount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.discount') }}
                        </th>
                        <td>
                            {{ $pharmacySale->discount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.paid_amount') }}
                        </th>
                        <td>
                            {{ $pharmacySale->paid_amount }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.payment_method') }}
                        </th>
                        <td>
                            {{ App\Models\PharmacySale::PAYMENT_METHOD_SELECT[$pharmacySale->payment_method] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySale.fields.notes') }}
                        </th>
                        <td>
                            {{ $pharmacySale->notes }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.pharmacy-sales.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection