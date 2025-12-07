@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.stockPurchaseItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.stock-purchase-items.update", [$stockPurchaseItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="stock_purchase_id">{{ trans('cruds.stockPurchaseItem.fields.stock_purchase') }}</label>
                <select class="form-control select2 {{ $errors->has('stock_purchase') ? 'is-invalid' : '' }}" name="stock_purchase_id" id="stock_purchase_id">
                    @foreach($stock_purchases as $id => $entry)
                        <option value="{{ $id }}" {{ (old('stock_purchase_id') ? old('stock_purchase_id') : $stockPurchaseItem->stock_purchase->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('stock_purchase'))
                    <div class="invalid-feedback">
                        {{ $errors->first('stock_purchase') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockPurchaseItem.fields.stock_purchase_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="medicine_id">{{ trans('cruds.stockPurchaseItem.fields.medicine') }}</label>
                <select class="form-control select2 {{ $errors->has('medicine') ? 'is-invalid' : '' }}" name="medicine_id" id="medicine_id">
                    @foreach($medicines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('medicine_id') ? old('medicine_id') : $stockPurchaseItem->medicine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('medicine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('medicine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockPurchaseItem.fields.medicine_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="quantity">{{ trans('cruds.stockPurchaseItem.fields.quantity') }}</label>
                <input class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}" type="number" name="quantity" id="quantity" value="{{ old('quantity', $stockPurchaseItem->quantity) }}" step="1">
                @if($errors->has('quantity'))
                    <div class="invalid-feedback">
                        {{ $errors->first('quantity') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockPurchaseItem.fields.quantity_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="expiry_date">{{ trans('cruds.stockPurchaseItem.fields.expiry_date') }}</label>
                <input class="form-control date {{ $errors->has('expiry_date') ? 'is-invalid' : '' }}" type="text" name="expiry_date" id="expiry_date" value="{{ old('expiry_date', $stockPurchaseItem->expiry_date) }}">
                @if($errors->has('expiry_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('expiry_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockPurchaseItem.fields.expiry_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="batch_no">{{ trans('cruds.stockPurchaseItem.fields.batch_no') }}</label>
                <input class="form-control {{ $errors->has('batch_no') ? 'is-invalid' : '' }}" type="text" name="batch_no" id="batch_no" value="{{ old('batch_no', $stockPurchaseItem->batch_no) }}">
                @if($errors->has('batch_no'))
                    <div class="invalid-feedback">
                        {{ $errors->first('batch_no') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockPurchaseItem.fields.batch_no_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="purchase_price">{{ trans('cruds.stockPurchaseItem.fields.purchase_price') }}</label>
                <input class="form-control {{ $errors->has('purchase_price') ? 'is-invalid' : '' }}" type="number" name="purchase_price" id="purchase_price" value="{{ old('purchase_price', $stockPurchaseItem->purchase_price) }}" step="0.01">
                @if($errors->has('purchase_price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('purchase_price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockPurchaseItem.fields.purchase_price_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="mrp">{{ trans('cruds.stockPurchaseItem.fields.mrp') }}</label>
                <input class="form-control {{ $errors->has('mrp') ? 'is-invalid' : '' }}" type="number" name="mrp" id="mrp" value="{{ old('mrp', $stockPurchaseItem->mrp) }}" step="0.01">
                @if($errors->has('mrp'))
                    <div class="invalid-feedback">
                        {{ $errors->first('mrp') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockPurchaseItem.fields.mrp_helper') }}</span>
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