@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.stockLedger.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.stock-ledgers.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.id') }}
                        </th>
                        <td>
                            {{ $stockLedger->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.item') }}
                        </th>
                        <td>
                            {{ $stockLedger->item->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.transaction_type') }}
                        </th>
                        <td>
                            {{ App\Models\StockLedger::TRANSACTION_TYPE_SELECT[$stockLedger->transaction_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.reference_type') }}
                        </th>
                        <td>
                            {{ App\Models\StockLedger::REFERENCE_TYPE_SELECT[$stockLedger->reference_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.reference') }}
                        </th>
                        <td>
                            {{ $stockLedger->reference }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.qty') }}
                        </th>
                        <td>
                            {{ $stockLedger->qty }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.balance_qty') }}
                        </th>
                        <td>
                            {{ $stockLedger->balance_qty }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.stockLedger.fields.date') }}
                        </th>
                        <td>
                            {{ $stockLedger->date }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.stock-ledgers.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection