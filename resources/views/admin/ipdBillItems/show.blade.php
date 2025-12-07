@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.ipdBillItem.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.ipd-bill-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBillItem.fields.id') }}
                        </th>
                        <td>
                            {{ $ipdBillItem->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBillItem.fields.ipd_bill') }}
                        </th>
                        <td>
                            {{ $ipdBillItem->ipd_bill->bill_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBillItem.fields.billing_item') }}
                        </th>
                        <td>
                            {{ $ipdBillItem->billing_item->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBillItem.fields.quantity') }}
                        </th>
                        <td>
                            {{ $ipdBillItem->quantity }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBillItem.fields.price') }}
                        </th>
                        <td>
                            {{ $ipdBillItem->price }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.ipdBillItem.fields.total') }}
                        </th>
                        <td>
                            {{ $ipdBillItem->total }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.ipd-bill-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection