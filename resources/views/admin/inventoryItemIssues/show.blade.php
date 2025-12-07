@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.inventoryItemIssue.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-item-issues.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.id') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssue->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.issue_date') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssue->issue_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.issued_to') }}
                        </th>
                        <td>
                            {{ App\Models\InventoryItemIssue::ISSUED_TO_SELECT[$inventoryItemIssue->issued_to] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.issued_by') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssue->issued_by->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssue.fields.remarks') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssue->remarks }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-item-issues.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection