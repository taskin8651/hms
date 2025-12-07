@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.ipdBillItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.ipd-bill-items.update", [$ipdBillItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="ipd_bill_id">{{ trans('cruds.ipdBillItem.fields.ipd_bill') }}</label>
                <select class="form-control select2 {{ $errors->has('ipd_bill') ? 'is-invalid' : '' }}" name="ipd_bill_id" id="ipd_bill_id">
                    @foreach($ipd_bills as $id => $entry)
                        <option value="{{ $id }}" {{ (old('ipd_bill_id') ? old('ipd_bill_id') : $ipdBillItem->ipd_bill->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('ipd_bill'))
                    <div class="invalid-feedback">
                        {{ $errors->first('ipd_bill') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.ipdBillItem.fields.ipd_bill_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="billing_item_id">{{ trans('cruds.ipdBillItem.fields.billing_item') }}</label>
                <select class="form-control select2 {{ $errors->has('billing_item') ? 'is-invalid' : '' }}" name="billing_item_id" id="billing_item_id">
                    @foreach($billing_items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('billing_item_id') ? old('billing_item_id') : $ipdBillItem->billing_item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('billing_item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('billing_item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.ipdBillItem.fields.billing_item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="quantity">{{ trans('cruds.ipdBillItem.fields.quantity') }}</label>
                <input class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}" type="number" name="quantity" id="quantity" value="{{ old('quantity', $ipdBillItem->quantity) }}" step="1">
                @if($errors->has('quantity'))
                    <div class="invalid-feedback">
                        {{ $errors->first('quantity') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.ipdBillItem.fields.quantity_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.ipdBillItem.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="number" name="price" id="price" value="{{ old('price', $ipdBillItem->price) }}" step="1">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.ipdBillItem.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="total">{{ trans('cruds.ipdBillItem.fields.total') }}</label>
                <input class="form-control {{ $errors->has('total') ? 'is-invalid' : '' }}" type="number" name="total" id="total" value="{{ old('total', $ipdBillItem->total) }}" step="1">
                @if($errors->has('total'))
                    <div class="invalid-feedback">
                        {{ $errors->first('total') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.ipdBillItem.fields.total_helper') }}</span>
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