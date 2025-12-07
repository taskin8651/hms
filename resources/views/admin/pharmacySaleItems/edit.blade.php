@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.pharmacySaleItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.pharmacy-sale-items.update", [$pharmacySaleItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="pharmacy_sale_id">{{ trans('cruds.pharmacySaleItem.fields.pharmacy_sale') }}</label>
                <select class="form-control select2 {{ $errors->has('pharmacy_sale') ? 'is-invalid' : '' }}" name="pharmacy_sale_id" id="pharmacy_sale_id">
                    @foreach($pharmacy_sales as $id => $entry)
                        <option value="{{ $id }}" {{ (old('pharmacy_sale_id') ? old('pharmacy_sale_id') : $pharmacySaleItem->pharmacy_sale->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('pharmacy_sale'))
                    <div class="invalid-feedback">
                        {{ $errors->first('pharmacy_sale') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySaleItem.fields.pharmacy_sale_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="medicine_id">{{ trans('cruds.pharmacySaleItem.fields.medicine') }}</label>
                <select class="form-control select2 {{ $errors->has('medicine') ? 'is-invalid' : '' }}" name="medicine_id" id="medicine_id">
                    @foreach($medicines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('medicine_id') ? old('medicine_id') : $pharmacySaleItem->medicine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('medicine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('medicine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySaleItem.fields.medicine_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="batch_no">{{ trans('cruds.pharmacySaleItem.fields.batch_no') }}</label>
                <input class="form-control {{ $errors->has('batch_no') ? 'is-invalid' : '' }}" type="text" name="batch_no" id="batch_no" value="{{ old('batch_no', $pharmacySaleItem->batch_no) }}">
                @if($errors->has('batch_no'))
                    <div class="invalid-feedback">
                        {{ $errors->first('batch_no') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySaleItem.fields.batch_no_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="quantity">{{ trans('cruds.pharmacySaleItem.fields.quantity') }}</label>
                <input class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}" type="number" name="quantity" id="quantity" value="{{ old('quantity', $pharmacySaleItem->quantity) }}" step="1">
                @if($errors->has('quantity'))
                    <div class="invalid-feedback">
                        {{ $errors->first('quantity') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySaleItem.fields.quantity_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.pharmacySaleItem.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="number" name="price" id="price" value="{{ old('price', $pharmacySaleItem->price) }}" step="0.01">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySaleItem.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="total">{{ trans('cruds.pharmacySaleItem.fields.total') }}</label>
                <input class="form-control {{ $errors->has('total') ? 'is-invalid' : '' }}" type="number" name="total" id="total" value="{{ old('total', $pharmacySaleItem->total) }}" step="0.01">
                @if($errors->has('total'))
                    <div class="invalid-feedback">
                        {{ $errors->first('total') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySaleItem.fields.total_helper') }}</span>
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