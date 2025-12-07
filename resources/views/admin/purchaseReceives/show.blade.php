@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.purchaseReceife.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.purchase-receives.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.id') }}
                        </th>
                        <td>
                            {{ $purchaseReceife->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.purchase_order') }}
                        </th>
                        <td>
                            {{ $purchaseReceife->purchase_order->quantity ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.receive_date') }}
                        </th>
                        <td>
                            {{ $purchaseReceife->receive_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.received_by') }}
                        </th>
                        <td>
                            {{ $purchaseReceife->received_by }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\PurchaseReceife::STATUS_SELECT[$purchaseReceife->status] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.purchaseReceife.fields.remarks') }}
                        </th>
                        <td>
                            {{ $purchaseReceife->remarks }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.purchase-receives.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection