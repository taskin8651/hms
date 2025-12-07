@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.stockPurchaseItem.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.stock-purchase-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.id') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.stock_purchase') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->stock_purchase->invoice_no ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.medicine') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->medicine->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.quantity') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->quantity }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.expiry_date') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->expiry_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.batch_no') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->batch_no }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.purchase_price') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->purchase_price }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockPurchaseItem.fields.mrp') }}
                        </th>
                        <td>
                            {{ $stockPurchaseItem->mrp }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.stock-purchase-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection