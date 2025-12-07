@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.opdBillItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.opd-bill-items.update", [$opdBillItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="opd_bill_id">{{ trans('cruds.opdBillItem.fields.opd_bill') }}</label>
                <select class="form-control select2 {{ $errors->has('opd_bill') ? 'is-invalid' : '' }}" name="opd_bill_id" id="opd_bill_id">
                    @foreach($opd_bills as $id => $entry)
                        <option value="{{ $id }}" {{ (old('opd_bill_id') ? old('opd_bill_id') : $opdBillItem->opd_bill->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('opd_bill'))
                    <div class="invalid-feedback">
                        {{ $errors->first('opd_bill') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdBillItem.fields.opd_bill_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="billing_item_id">{{ trans('cruds.opdBillItem.fields.billing_item') }}</label>
                <select class="form-control select2 {{ $errors->has('billing_item') ? 'is-invalid' : '' }}" name="billing_item_id" id="billing_item_id">
                    @foreach($billing_items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('billing_item_id') ? old('billing_item_id') : $opdBillItem->billing_item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('billing_item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('billing_item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdBillItem.fields.billing_item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="quantity">{{ trans('cruds.opdBillItem.fields.quantity') }}</label>
                <input class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}" type="number" name="quantity" id="quantity" value="{{ old('quantity', $opdBillItem->quantity) }}" step="1">
                @if($errors->has('quantity'))
                    <div class="invalid-feedback">
                        {{ $errors->first('quantity') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdBillItem.fields.quantity_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.opdBillItem.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="number" name="price" id="price" value="{{ old('price', $opdBillItem->price) }}" step="1">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdBillItem.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="total">{{ trans('cruds.opdBillItem.fields.total') }}</label>
                <input class="form-control {{ $errors->has('total') ? 'is-invalid' : '' }}" type="number" name="total" id="total" value="{{ old('total', $opdBillItem->total) }}" step="1">
                @if($errors->has('total'))
                    <div class="invalid-feedback">
                        {{ $errors->first('total') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdBillItem.fields.total_helper') }}</span>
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