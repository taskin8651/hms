@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.stockLedger.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.stock-ledgers.update", [$stockLedger->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="item_id">{{ trans('cruds.stockLedger.fields.item') }}</label>
                <select class="form-control select2 {{ $errors->has('item') ? 'is-invalid' : '' }}" name="item_id" id="item_id">
                    @foreach($items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('item_id') ? old('item_id') : $stockLedger->item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockLedger.fields.item_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.stockLedger.fields.transaction_type') }}</label>
                <select class="form-control {{ $errors->has('transaction_type') ? 'is-invalid' : '' }}" name="transaction_type" id="transaction_type">
                    <option value disabled {{ old('transaction_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\StockLedger::TRANSACTION_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('transaction_type', $stockLedger->transaction_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('transaction_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('transaction_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockLedger.fields.transaction_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.stockLedger.fields.reference_type') }}</label>
                <select class="form-control {{ $errors->has('reference_type') ? 'is-invalid' : '' }}" name="reference_type" id="reference_type">
                    <option value disabled {{ old('reference_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\StockLedger::REFERENCE_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('reference_type', $stockLedger->reference_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('reference_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('reference_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockLedger.fields.reference_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="reference">{{ trans('cruds.stockLedger.fields.reference') }}</label>
                <input class="form-control {{ $errors->has('reference') ? 'is-invalid' : '' }}" type="text" name="reference" id="reference" value="{{ old('reference', $stockLedger->reference) }}">
                @if($errors->has('reference'))
                    <div class="invalid-feedback">
                        {{ $errors->first('reference') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockLedger.fields.reference_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="qty">{{ trans('cruds.stockLedger.fields.qty') }}</label>
                <input class="form-control {{ $errors->has('qty') ? 'is-invalid' : '' }}" type="number" name="qty" id="qty" value="{{ old('qty', $stockLedger->qty) }}" step="1">
                @if($errors->has('qty'))
                    <div class="invalid-feedback">
                        {{ $errors->first('qty') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockLedger.fields.qty_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="balance_qty">{{ trans('cruds.stockLedger.fields.balance_qty') }}</label>
                <input class="form-control {{ $errors->has('balance_qty') ? 'is-invalid' : '' }}" type="number" name="balance_qty" id="balance_qty" value="{{ old('balance_qty', $stockLedger->balance_qty) }}" step="1">
                @if($errors->has('balance_qty'))
                    <div class="invalid-feedback">
                        {{ $errors->first('balance_qty') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockLedger.fields.balance_qty_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date">{{ trans('cruds.stockLedger.fields.date') }}</label>
                <input class="form-control datetime {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="date" id="date" value="{{ old('date', $stockLedger->date) }}">
                @if($errors->has('date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockLedger.fields.date_helper') }}</span>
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