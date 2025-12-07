@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.inventoryStockAdjustment.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-stock-adjustments.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryStockAdjustment.fields.id') }}
                        </th>
                        <td>
                            {{ $inventoryStockAdjustment->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryStockAdjustment.fields.item') }}
                        </th>
                        <td>
                            {{ $inventoryStockAdjustment->item->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryStockAdjustment.fields.adjustment_type') }}
                        </th>
                        <td>
                            {{ App\Models\InventoryStockAdjustment::ADJUSTMENT_TYPE_SELECT[$inventoryStockAdjustment->adjustment_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryStockAdjustment.fields.qty') }}
                        </th>
                        <td>
                            {{ $inventoryStockAdjustment->qty }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryStockAdjustment.fields.reason') }}
                        </th>
                        <td>
                            {{ $inventoryStockAdjustment->reason }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryStockAdjustment.fields.adjusted_by') }}
                        </th>
                        <td>
                            {{ $inventoryStockAdjustment->adjusted_by->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryStockAdjustment.fields.adjusted_at') }}
                        </th>
                        <td>
                            {{ $inventoryStockAdjustment->adjusted_at }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-stock-adjustments.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection