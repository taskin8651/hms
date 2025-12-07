@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.stockAdjustment.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.stock-adjustments.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.id') }}
                        </th>
                        <td>
                            {{ $stockAdjustment->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.medicine') }}
                        </th>
                        <td>
                            {{ $stockAdjustment->medicine->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.type') }}
                        </th>
                        <td>
                            {{ App\Models\StockAdjustment::TYPE_SELECT[$stockAdjustment->type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.quantity') }}
                        </th>
                        <td>
                            {{ $stockAdjustment->quantity }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.reason') }}
                        </th>
                        <td>
                            {{ $stockAdjustment->reason }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockAdjustment.fields.adjusted_at') }}
                        </th>
                        <td>
                            {{ $stockAdjustment->adjusted_at }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.stock-adjustments.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection