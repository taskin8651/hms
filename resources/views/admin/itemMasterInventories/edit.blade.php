@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.itemMasterInventory.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.item-master-inventories.update", [$itemMasterInventory->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="category_id">{{ trans('cruds.itemMasterInventory.fields.category') }}</label>
                <select class="form-control select2 {{ $errors->has('category') ? 'is-invalid' : '' }}" name="category_id" id="category_id">
                    @foreach($categories as $id => $entry)
                        <option value="{{ $id }}" {{ (old('category_id') ? old('category_id') : $itemMasterInventory->category->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('category'))
                    <div class="invalid-feedback">
                        {{ $errors->first('category') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.itemMasterInventory.fields.category_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="name">{{ trans('cruds.itemMasterInventory.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $itemMasterInventory->name) }}">
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.itemMasterInventory.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="code">{{ trans('cruds.itemMasterInventory.fields.code') }}</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $itemMasterInventory->code) }}">
                @if($errors->has('code'))
                    <div class="invalid-feedback">
                        {{ $errors->first('code') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.itemMasterInventory.fields.code_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.itemMasterInventory.fields.unit') }}</label>
                <select class="form-control {{ $errors->has('unit') ? 'is-invalid' : '' }}" name="unit" id="unit">
                    <option value disabled {{ old('unit', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\ItemMasterInventory::UNIT_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('unit', $itemMasterInventory->unit) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('unit'))
                    <div class="invalid-feedback">
                        {{ $errors->first('unit') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.itemMasterInventory.fields.unit_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="reorder_level">{{ trans('cruds.itemMasterInventory.fields.reorder_level') }}</label>
                <input class="form-control {{ $errors->has('reorder_level') ? 'is-invalid' : '' }}" type="number" name="reorder_level" id="reorder_level" value="{{ old('reorder_level', $itemMasterInventory->reorder_level) }}" step="1">
                @if($errors->has('reorder_level'))
                    <div class="invalid-feedback">
                        {{ $errors->first('reorder_level') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.itemMasterInventory.fields.reorder_level_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="description">{{ trans('cruds.itemMasterInventory.fields.description') }}</label>
                <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description" id="description">{{ old('description', $itemMasterInventory->description) }}</textarea>
                @if($errors->has('description'))
                    <div class="invalid-feedback">
                        {{ $errors->first('description') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.itemMasterInventory.fields.description_helper') }}</span>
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