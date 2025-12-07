<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOpdBillRequest;
use App\Http\Requests\UpdateOpdBillRequest;
use App\Http\Resources\Admin\OpdBillResource;
use App\Models\OpdBill;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OpdBillApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('opd_bill_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OpdBillResource(OpdBill::with(['opd', 'patient'])->get());
    }

    public function store(StoreOpdBillRequest $request)
    {
        $opdBill = OpdBill::create($request->all());

        return (new OpdBillResource($opdBill))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(OpdBill $opdBill)
    {
        abort_if(Gate::denies('opd_bill_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OpdBillResource($opdBill->load(['opd', 'patient']));
    }

    public function update(UpdateOpdBillRequest $request, OpdBill $opdBill)
    {
        $opdBill->update($request->all());

        return (new OpdBillResource($opdBill))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(OpdBill $opdBill)
    {
        abort_if(Gate::denies('opd_bill_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBill->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
