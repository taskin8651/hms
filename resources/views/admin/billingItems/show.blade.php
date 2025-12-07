@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.billingItem.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.billing-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.billingItem.fields.id') }}
                        </th>
                        <td>
                            {{ $billingItem->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.billingItem.fields.name') }}
                        </th>
                        <td>
                            {{ $billingItem->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.billingItem.fields.description') }}
                        </th>
                        <td>
                            {{ $billingItem->description }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.billingItem.fields.charge_type') }}
                        </th>
                        <td>
                            {{ App\Models\BillingItem::CHARGE_TYPE_SELECT[$billingItem->charge_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.billingItem.fields.price') }}
                        </th>
                        <td>
                            {{ $billingItem->price }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.billingItem.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\BillingItem::STATUS_SELECT[$billingItem->status] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.billing-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection