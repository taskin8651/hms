@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.radiologyOrderItem.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-order-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrderItem.fields.id') }}
                        </th>
                        <td>
                            {{ $radiologyOrderItem->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrderItem.fields.radiology_order') }}
                        </th>
                        <td>
                            {{ $radiologyOrderItem->radiology_order->order_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrderItem.fields.test') }}
                        </th>
                        <td>
                            {{ $radiologyOrderItem->test->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrderItem.fields.price') }}
                        </th>
                        <td>
                            {{ $radiologyOrderItem->price }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyOrderItem.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\RadiologyOrderItem::STATUS_SELECT[$radiologyOrderItem->status] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-order-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection