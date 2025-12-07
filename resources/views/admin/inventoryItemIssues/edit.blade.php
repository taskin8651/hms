@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.inventoryItemIssue.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.inventory-item-issues.update", [$inventoryItemIssue->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="issue_date">{{ trans('cruds.inventoryItemIssue.fields.issue_date') }}</label>
                <input class="form-control datetime {{ $errors->has('issue_date') ? 'is-invalid' : '' }}" type="text" name="issue_date" id="issue_date" value="{{ old('issue_date', $inventoryItemIssue->issue_date) }}">
                @if($errors->has('issue_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('issue_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemIssue.fields.issue_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.inventoryItemIssue.fields.issued_to') }}</label>
                <select class="form-control {{ $errors->has('issued_to') ? 'is-invalid' : '' }}" name="issued_to" id="issued_to">
                    <option value disabled {{ old('issued_to', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\InventoryItemIssue::ISSUED_TO_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('issued_to', $inventoryItemIssue->issued_to) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('issued_to'))
                    <div class="invalid-feedback">
                        {{ $errors->first('issued_to') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemIssue.fields.issued_to_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="issued_by_id">{{ trans('cruds.inventoryItemIssue.fields.issued_by') }}</label>
                <select class="form-control select2 {{ $errors->has('issued_by') ? 'is-invalid' : '' }}" name="issued_by_id" id="issued_by_id">
                    @foreach($issued_bies as $id => $entry)
                        <option value="{{ $id }}" {{ (old('issued_by_id') ? old('issued_by_id') : $inventoryItemIssue->issued_by->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('issued_by'))
                    <div class="invalid-feedback">
                        {{ $errors->first('issued_by') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemIssue.fields.issued_by_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="remarks">{{ trans('cruds.inventoryItemIssue.fields.remarks') }}</label>
                <textarea class="form-control {{ $errors->has('remarks') ? 'is-invalid' : '' }}" name="remarks" id="remarks">{{ old('remarks', $inventoryItemIssue->remarks) }}</textarea>
                @if($errors->has('remarks'))
                    <div class="invalid-feedback">
                        {{ $errors->first('remarks') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.inventoryItemIssue.fields.remarks_helper') }}</span>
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