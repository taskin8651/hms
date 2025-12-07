@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.purchaseReceiveItem.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.purchase-receive-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.id') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.purchase_receive') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->purchase_receive->receive_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.purchase_order_item') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->purchase_order_item->quantity ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.item') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->item->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.received_qty') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->received_qty }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.batch_number') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->batch_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.expiry_date') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->expiry_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceiveItem.fields.mrp') }}
                        </th>
                        <td>
                            {{ $purchaseReceiveItem->mrp }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.purchase-receive-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection