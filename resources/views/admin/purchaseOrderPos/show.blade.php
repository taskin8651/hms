@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.purchaseOrderPo.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.purchase-order-pos.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.id') }}
                        </th>
                        <td>
                            {{ $purchaseOrderPo->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.supplier') }}
                        </th>
                        <td>
                            {{ $purchaseOrderPo->supplier->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.order_date') }}
                        </th>
                        <td>
                            {{ $purchaseOrderPo->order_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.expected_date') }}
                        </th>
                        <td>
                            {{ $purchaseOrderPo->expected_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\PurchaseOrderPo::STATUS_SELECT[$purchaseOrderPo->status] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseOrderPo.fields.remarks') }}
                        </th>
                        <td>
                            {{ $purchaseOrderPo->remarks }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.purchase-order-pos.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection