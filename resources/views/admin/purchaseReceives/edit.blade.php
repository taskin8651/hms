@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.purchaseReceife.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.purchase-receives.update", [$purchaseReceife->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="purchase_order_id">{{ trans('cruds.purchaseReceife.fields.purchase_order') }}</label>
                <select class="form-control select2 {{ $errors->has('purchase_order') ? 'is-invalid' : '' }}" name="purchase_order_id" id="purchase_order_id">
                    @foreach($purchase_orders as $id => $entry)
                        <option value="{{ $id }}" {{ (old('purchase_order_id') ? old('purchase_order_id') : $purchaseReceife->purchase_order->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('purchase_order'))
                    <div class="invalid-feedback">
                        {{ $errors->first('purchase_order') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceife.fields.purchase_order_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="receive_date">{{ trans('cruds.purchaseReceife.fields.receive_date') }}</label>
                <input class="form-control datetime {{ $errors->has('receive_date') ? 'is-invalid' : '' }}" type="text" name="receive_date" id="receive_date" value="{{ old('receive_date', $purchaseReceife->receive_date) }}">
                @if($errors->has('receive_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('receive_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceife.fields.receive_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="received_by">{{ trans('cruds.purchaseReceife.fields.received_by') }}</label>
                <input class="form-control datetime {{ $errors->has('received_by') ? 'is-invalid' : '' }}" type="text" name="received_by" id="received_by" value="{{ old('received_by', $purchaseReceife->received_by) }}">
                @if($errors->has('received_by'))
                    <div class="invalid-feedback">
                        {{ $errors->first('received_by') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceife.fields.received_by_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.purchaseReceife.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\PurchaseReceife::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $purchaseReceife->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceife.fields.status_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="remarks">{{ trans('cruds.purchaseReceife.fields.remarks') }}</label>
                <textarea class="form-control {{ $errors->has('remarks') ? 'is-invalid' : '' }}" name="remarks" id="remarks">{{ old('remarks', $purchaseReceife->remarks) }}</textarea>
                @if($errors->has('remarks'))
                    <div class="invalid-feedback">
                        {{ $errors->first('remarks') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseReceife.fields.remarks_helper') }}</span>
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