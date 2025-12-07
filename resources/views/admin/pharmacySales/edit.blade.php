@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.pharmacySale.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.pharmacy-sales.update", [$pharmacySale->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="sale_no">{{ trans('cruds.pharmacySale.fields.sale_no') }}</label>
                <input class="form-control {{ $errors->has('sale_no') ? 'is-invalid' : '' }}" type="text" name="sale_no" id="sale_no" value="{{ old('sale_no', $pharmacySale->sale_no) }}">
                @if($errors->has('sale_no'))
                    <div class="invalid-feedback">
                        {{ $errors->first('sale_no') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.sale_no_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="sale_date">{{ trans('cruds.pharmacySale.fields.sale_date') }}</label>
                <input class="form-control datetime {{ $errors->has('sale_date') ? 'is-invalid' : '' }}" type="text" name="sale_date" id="sale_date" value="{{ old('sale_date', $pharmacySale->sale_date) }}">
                @if($errors->has('sale_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('sale_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.sale_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="patient_id">{{ trans('cruds.pharmacySale.fields.patient') }}</label>
                <select class="form-control select2 {{ $errors->has('patient') ? 'is-invalid' : '' }}" name="patient_id" id="patient_id">
                    @foreach($patients as $id => $entry)
                        <option value="{{ $id }}" {{ (old('patient_id') ? old('patient_id') : $pharmacySale->patient->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('patient'))
                    <div class="invalid-feedback">
                        {{ $errors->first('patient') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.patient_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ipd_id">{{ trans('cruds.pharmacySale.fields.ipd') }}</label>
                <select class="form-control select2 {{ $errors->has('ipd') ? 'is-invalid' : '' }}" name="ipd_id" id="ipd_id">
                    @foreach($ipds as $id => $entry)
                        <option value="{{ $id }}" {{ (old('ipd_id') ? old('ipd_id') : $pharmacySale->ipd->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('ipd'))
                    <div class="invalid-feedback">
                        {{ $errors->first('ipd') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.ipd_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="total_amount">{{ trans('cruds.pharmacySale.fields.total_amount') }}</label>
                <input class="form-control {{ $errors->has('total_amount') ? 'is-invalid' : '' }}" type="number" name="total_amount" id="total_amount" value="{{ old('total_amount', $pharmacySale->total_amount) }}" step="0.01">
                @if($errors->has('total_amount'))
                    <div class="invalid-feedback">
                        {{ $errors->first('total_amount') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.total_amount_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="discount">{{ trans('cruds.pharmacySale.fields.discount') }}</label>
                <input class="form-control {{ $errors->has('discount') ? 'is-invalid' : '' }}" type="number" name="discount" id="discount" value="{{ old('discount', $pharmacySale->discount) }}" step="0.01">
                @if($errors->has('discount'))
                    <div class="invalid-feedback">
                        {{ $errors->first('discount') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.discount_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="paid_amount">{{ trans('cruds.pharmacySale.fields.paid_amount') }}</label>
                <input class="form-control {{ $errors->has('paid_amount') ? 'is-invalid' : '' }}" type="number" name="paid_amount" id="paid_amount" value="{{ old('paid_amount', $pharmacySale->paid_amount) }}" step="0.01">
                @if($errors->has('paid_amount'))
                    <div class="invalid-feedback">
                        {{ $errors->first('paid_amount') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.paid_amount_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.pharmacySale.fields.payment_method') }}</label>
                <select class="form-control {{ $errors->has('payment_method') ? 'is-invalid' : '' }}" name="payment_method" id="payment_method">
                    <option value disabled {{ old('payment_method', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\PharmacySale::PAYMENT_METHOD_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('payment_method', $pharmacySale->payment_method) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('payment_method'))
                    <div class="invalid-feedback">
                        {{ $errors->first('payment_method') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.payment_method_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="notes">{{ trans('cruds.pharmacySale.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes">{{ old('notes', $pharmacySale->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.pharmacySale.fields.notes_helper') }}</span>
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