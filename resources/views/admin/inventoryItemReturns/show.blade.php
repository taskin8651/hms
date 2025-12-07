@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.inventoryItemReturn.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-item-returns.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.id') }}
                        </th>
                        <td>
                            {{ $inventoryItemReturn->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.item_issue') }}
                        </th>
                        <td>
                            {{ $inventoryItemReturn->item_issue->issue_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.returned_qty') }}
                        </th>
                        <td>
                            {{ $inventoryItemReturn->returned_qty }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.returned_by') }}
                        </th>
                        <td>
                            {{ $inventoryItemReturn->returned_by->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemReturn.fields.return_date') }}
                        </th>
                        <td>
                            {{ $inventoryItemReturn->return_date }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-item-returns.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection