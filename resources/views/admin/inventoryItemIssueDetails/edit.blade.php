@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.inventoryItemIssueDetail.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.inventory-item-issue-details.update", [$inventoryItemIssueDetail->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="item_issue_id">{{ trans('cruds.inventoryItemIssueDetail.fields.item_issue') }}</label>
                <select class="form-control select2 {{ $errors->has('item_issue') ? 'is-invalid' : '' }}" name="item_issue_id" id="item_issue_id">
                    @foreach($item_issues as $id => $entry)
                        <option value="{{ $id }}" {{ (old('item_issue_id') ? old('item_issue_id') : $inventoryItemIssueDetail->item_issue->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('item_issue'))
                    <div class="invalid-feedback">
                        {{ $errors->first('item_issue') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemIssueDetail.fields.item_issue_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="item_id">{{ trans('cruds.inventoryItemIssueDetail.fields.item') }}</label>
                <select class="form-control select2 {{ $errors->has('item') ? 'is-invalid' : '' }}" name="item_id" id="item_id">
                    @foreach($items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('item_id') ? old('item_id') : $inventoryItemIssueDetail->item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemIssueDetail.fields.item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="issued_qty">{{ trans('cruds.inventoryItemIssueDetail.fields.issued_qty') }}</label>
                <input class="form-control {{ $errors->has('issued_qty') ? 'is-invalid' : '' }}" type="number" name="issued_qty" id="issued_qty" value="{{ old('issued_qty', $inventoryItemIssueDetail->issued_qty) }}" step="1">
                @if($errors->has('issued_qty'))
                    <div class="invalid-feedback">
                        {{ $errors->first('issued_qty') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemIssueDetail.fields.issued_qty_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection