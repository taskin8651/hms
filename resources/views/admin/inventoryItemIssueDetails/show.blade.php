@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.inventoryItemIssueDetail.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-item-issue-details.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssueDetail.fields.id') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssueDetail->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssueDetail.fields.item_issue') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssueDetail->item_issue->issue_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssueDetail.fields.item') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssueDetail->item->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inventoryItemIssueDetail.fields.issued_qty') }}
                        </th>
                        <td>
                            {{ $inventoryItemIssueDetail->issued_qty }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inventory-item-issue-details.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection