@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.bedAllocation.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.bed-allocations.update", [$bedAllocation->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="admission_id">{{ trans('cruds.bedAllocation.fields.admission') }}</label>
                <select class="form-control select2 {{ $errors->has('admission') ? 'is-invalid' : '' }}" name="admission_id" id="admission_id">
                    @foreach($admissions as $id => $entry)
                        <option value="{{ $id }}" {{ (old('admission_id') ? old('admission_id') : $bedAllocation->admission->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('admission'))
                    <div class="invalid-feedback">
                        {{ $errors->first('admission') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.bedAllocation.fields.admission_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="bed_id">{{ trans('cruds.bedAllocation.fields.bed') }}</label>
                <select class="form-control select2 {{ $errors->has('bed') ? 'is-invalid' : '' }}" name="bed_id" id="bed_id">
                    @foreach($beds as $id => $entry)
                        <option value="{{ $id }}" {{ (old('bed_id') ? old('bed_id') : $bedAllocation->bed->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('bed'))
                    <div class="invalid-feedback">
                        {{ $errors->first('bed') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.bedAllocation.fields.bed_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="allocated_at">{{ trans('cruds.bedAllocation.fields.allocated_at') }}</label>
                <input class="form-control datetime {{ $errors->has('allocated_at') ? 'is-invalid' : '' }}" type="text" name="allocated_at" id="allocated_at" value="{{ old('allocated_at', $bedAllocation->allocated_at) }}">
                @if($errors->has('allocated_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('allocated_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.bedAllocation.fields.allocated_at_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="released_at">{{ trans('cruds.bedAllocation.fields.released_at') }}</label>
                <input class="form-control datetime {{ $errors->has('released_at') ? 'is-invalid' : '' }}" type="text" name="released_at" id="released_at" value="{{ old('released_at', $bedAllocation->released_at) }}">
                @if($errors->has('released_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('released_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.bedAllocation.fields.released_at_helper') }}</span>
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