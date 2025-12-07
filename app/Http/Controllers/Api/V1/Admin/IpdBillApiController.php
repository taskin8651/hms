<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIpdBillRequest;
use App\Http\Requests\UpdateIpdBillRequest;
use App\Http\Resources\Admin\IpdBillResource;
use App\Models\IpdBill;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IpdBillApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('ipd_bill_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new IpdBillResource(IpdBill::with(['ipd', 'patient'])->get());
    }

    public function store(StoreIpdBillRequest $request)
    {
        $ipdBill = IpdBill::create($request->all());

        return (new IpdBillResource($ipdBill))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(IpdBill $ipdBill)
    {
        abort_if(Gate::denies('ipd_bill_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new IpdBillResource($ipdBill->load(['ipd', 'patient']));
    }

    public function update(UpdateIpdBillRequest $request, IpdBill $ipdBill)
    {
        $ipdBill->update($request->all());

        return (new IpdBillResource($ipdBill))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(IpdBill $ipdBill)
    {
        abort_if(Gate::denies('ipd_bill_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBill->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
