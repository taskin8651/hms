@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.pharmacySaleItem.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.pharmacy-sale-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySaleItem.fields.id') }}
                        </th>
                        <td>
                            {{ $pharmacySaleItem->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySaleItem.fields.pharmacy_sale') }}
                        </th>
                        <td>
                            {{ $pharmacySaleItem->pharmacy_sale->sale_no ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySaleItem.fields.medicine') }}
                        </th>
                        <td>
                            {{ $pharmacySaleItem->medicine->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySaleItem.fields.batch_no') }}
                        </th>
                        <td>
                            {{ $pharmacySaleItem->batch_no }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySaleItem.fields.quantity') }}
                        </th>
                        <td>
                            {{ $pharmacySaleItem->quantity }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySaleItem.fields.price') }}
                        </th>
                        <td>
                            {{ $pharmacySaleItem->price }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.pharmacySaleItem.fields.total') }}
                        </th>
                        <td>
                            {{ $pharmacySaleItem->total }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.pharmacy-sale-items.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection