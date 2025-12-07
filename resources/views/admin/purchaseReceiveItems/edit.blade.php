@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.purchaseReceiveItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.purchase-receive-items.update", [$purchaseReceiveItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="purchase_receive_id">{{ trans('cruds.purchaseReceiveItem.fields.purchase_receive') }}</label>
                <select class="form-control select2 {{ $errors->has('purchase_receive') ? 'is-invalid' : '' }}" name="purchase_receive_id" id="purchase_receive_id">
                    @foreach($purchase_receives as $id => $entry)
                        <option value="{{ $id }}" {{ (old('purchase_receive_id') ? old('purchase_receive_id') : $purchaseReceiveItem->purchase_receive->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('purchase_receive'))
                    <div class="invalid-feedback">
                        {{ $errors->first('purchase_receive') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceiveItem.fields.purchase_receive_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="purchase_order_item_id">{{ trans('cruds.purchaseReceiveItem.fields.purchase_order_item') }}</label>
                <select class="form-control select2 {{ $errors->has('purchase_order_item') ? 'is-invalid' : '' }}" name="purchase_order_item_id" id="purchase_order_item_id">
                    @foreach($purchase_order_items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('purchase_order_item_id') ? old('purchase_order_item_id') : $purchaseReceiveItem->purchase_order_item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('purchase_order_item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('purchase_order_item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceiveItem.fields.purchase_order_item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="item_id">{{ trans('cruds.purchaseReceiveItem.fields.item') }}</label>
                <select class="form-control select2 {{ $errors->has('item') ? 'is-invalid' : '' }}" name="item_id" id="item_id">
                    @foreach($items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('item_id') ? old('item_id') : $purchaseReceiveItem->item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceiveItem.fields.item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="received_qty">{{ trans('cruds.purchaseReceiveItem.fields.received_qty') }}</label>
                <input class="form-control {{ $errors->has('received_qty') ? 'is-invalid' : '' }}" type="number" name="received_qty" id="received_qty" value="{{ old('received_qty', $purchaseReceiveItem->received_qty) }}" step="1">
                @if($errors->has('received_qty'))
                    <div class="invalid-feedback">
                        {{ $errors->first('received_qty') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceiveItem.fields.received_qty_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="batch_number">{{ trans('cruds.purchaseReceiveItem.fields.batch_number') }}</label>
                <input class="form-control {{ $errors->has('batch_number') ? 'is-invalid' : '' }}" type="text" name="batch_number" id="batch_number" value="{{ old('batch_number', $purchaseReceiveItem->batch_number) }}">
                @if($errors->has('batch_number'))
                    <div class="invalid-feedback">
                        {{ $errors->first('batch_number') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceiveItem.fields.batch_number_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="expiry_date">{{ trans('cruds.purchaseReceiveItem.fields.expiry_date') }}</label>
                <input class="form-control datetime {{ $errors->has('expiry_date') ? 'is-invalid' : '' }}" type="text" name="expiry_date" id="expiry_date" value="{{ old('expiry_date', $purchaseReceiveItem->expiry_date) }}">
                @if($errors->has('expiry_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('expiry_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceiveItem.fields.expiry_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="mrp">{{ trans('cruds.purchaseReceiveItem.fields.mrp') }}</label>
                <input class="form-control {{ $errors->has('mrp') ? 'is-invalid' : '' }}" type="number" name="mrp" id="mrp" value="{{ old('mrp', $purchaseReceiveItem->mrp) }}" step="0.01">
                @if($errors->has('mrp'))
                    <div class="invalid-feedback">
                        {{ $errors->first('mrp') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceiveItem.fields.mrp_helper') }}</span>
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