<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdvancePaymentRequest;
use App\Http\Requests\UpdateAdvancePaymentRequest;
use App\Http\Resources\Admin\AdvancePaymentResource;
use App\Models\AdvancePayment;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdvancePaymentApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('advance_payment_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new AdvancePaymentResource(AdvancePayment::with(['patient', 'ipd'])->get());
    }

    public function store(StoreAdvancePaymentRequest $request)
    {
        $advancePayment = AdvancePayment::create($request->all());

        return (new AdvancePaymentResource($advancePayment))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(AdvancePayment $advancePayment)
    {
        abort_if(Gate::denies('advance_payment_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new AdvancePaymentResource($advancePayment->load(['patient', 'ipd']));
    }

    public function update(UpdateAdvancePaymentRequest $request, AdvancePayment $advancePayment)
    {
        $advancePayment->update($request->all());

        return (new AdvancePaymentResource($advancePayment))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(AdvancePayment $advancePayment)
    {
        abort_if(Gate::denies('advance_payment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $advancePayment->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
