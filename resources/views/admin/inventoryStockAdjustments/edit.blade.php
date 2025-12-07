@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.inventoryStockAdjustment.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.inventory-stock-adjustments.update", [$inventoryStockAdjustment->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="item_id">{{ trans('cruds.inventoryStockAdjustment.fields.item') }}</label>
                <select class="form-control select2 {{ $errors->has('item') ? 'is-invalid' : '' }}" name="item_id" id="item_id">
                    @foreach($items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('item_id') ? old('item_id') : $inventoryStockAdjustment->item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryStockAdjustment.fields.item_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.inventoryStockAdjustment.fields.adjustment_type') }}</label>
                <select class="form-control {{ $errors->has('adjustment_type') ? 'is-invalid' : '' }}" name="adjustment_type" id="adjustment_type">
                    <option value disabled {{ old('adjustment_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\InventoryStockAdjustment::ADJUSTMENT_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('adjustment_type', $inventoryStockAdjustment->adjustment_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('adjustment_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('adjustment_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryStockAdjustment.fields.adjustment_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="qty">{{ trans('cruds.inventoryStockAdjustment.fields.qty') }}</label>
                <input class="form-control {{ $errors->has('qty') ? 'is-invalid' : '' }}" type="text" name="qty" id="qty" value="{{ old('qty', $inventoryStockAdjustment->qty) }}">
                @if($errors->has('qty'))
                    <div class="invalid-feedback">
                        {{ $errors->first('qty') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryStockAdjustment.fields.qty_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="reason">{{ trans('cruds.inventoryStockAdjustment.fields.reason') }}</label>
                <textarea class="form-control {{ $errors->has('reason') ? 'is-invalid' : '' }}" name="reason" id="reason">{{ old('reason', $inventoryStockAdjustment->reason) }}</textarea>
                @if($errors->has('reason'))
                    <div class="invalid-feedback">
                        {{ $errors->first('reason') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryStockAdjustment.fields.reason_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="adjusted_by_id">{{ trans('cruds.inventoryStockAdjustment.fields.adjusted_by') }}</label>
                <select class="form-control select2 {{ $errors->has('adjusted_by') ? 'is-invalid' : '' }}" name="adjusted_by_id" id="adjusted_by_id">
                    @foreach($adjusted_bies as $id => $entry)
                        <option value="{{ $id }}" {{ (old('adjusted_by_id') ? old('adjusted_by_id') : $inventoryStockAdjustment->adjusted_by->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('adjusted_by'))
                    <div class="invalid-feedback">
                        {{ $errors->first('adjusted_by') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryStockAdjustment.fields.adjusted_by_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="adjusted_at">{{ trans('cruds.inventoryStockAdjustment.fields.adjusted_at') }}</label>
                <input class="form-control datetime {{ $errors->has('adjusted_at') ? 'is-invalid' : '' }}" type="text" name="adjusted_at" id="adjusted_at" value="{{ old('adjusted_at', $inventoryStockAdjustment->adjusted_at) }}">
                @if($errors->has('adjusted_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('adjusted_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryStockAdjustment.fields.adjusted_at_helper') }}</span>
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