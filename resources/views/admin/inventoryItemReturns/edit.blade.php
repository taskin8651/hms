@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.inventoryItemReturn.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.inventory-item-returns.update", [$inventoryItemReturn->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="item_issue_id">{{ trans('cruds.inventoryItemReturn.fields.item_issue') }}</label>
                <select class="form-control select2 {{ $errors->has('item_issue') ? 'is-invalid' : '' }}" name="item_issue_id" id="item_issue_id">
                    @foreach($item_issues as $id => $entry)
                        <option value="{{ $id }}" {{ (old('item_issue_id') ? old('item_issue_id') : $inventoryItemReturn->item_issue->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('item_issue'))
                    <div class="invalid-feedback">
                        {{ $errors->first('item_issue') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemReturn.fields.item_issue_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="returned_qty">{{ trans('cruds.inventoryItemReturn.fields.returned_qty') }}</label>
                <input class="form-control {{ $errors->has('returned_qty') ? 'is-invalid' : '' }}" type="number" name="returned_qty" id="returned_qty" value="{{ old('returned_qty', $inventoryItemReturn->returned_qty) }}" step="1">
                @if($errors->has('returned_qty'))
                    <div class="invalid-feedback">
                        {{ $errors->first('returned_qty') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemReturn.fields.returned_qty_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="returned_by_id">{{ trans('cruds.inventoryItemReturn.fields.returned_by') }}</label>
                <select class="form-control select2 {{ $errors->has('returned_by') ? 'is-invalid' : '' }}" name="returned_by_id" id="returned_by_id">
                    @foreach($returned_bies as $id => $entry)
                        <option value="{{ $id }}" {{ (old('returned_by_id') ? old('returned_by_id') : $inventoryItemReturn->returned_by->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('returned_by'))
                    <div class="invalid-feedback">
                        {{ $errors->first('returned_by') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemReturn.fields.returned_by_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="return_date">{{ trans('cruds.inventoryItemReturn.fields.return_date') }}</label>
                <input class="form-control datetime {{ $errors->has('return_date') ? 'is-invalid' : '' }}" type="text" name="return_date" id="return_date" value="{{ old('return_date', $inventoryItemReturn->return_date) }}">
                @if($errors->has('return_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('return_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemReturn.fields.return_date_helper') }}</span>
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