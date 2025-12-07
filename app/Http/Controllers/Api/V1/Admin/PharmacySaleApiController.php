<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePharmacySaleRequest;
use App\Http\Requests\UpdatePharmacySaleRequest;
use App\Http\Resources\Admin\PharmacySaleResource;
use App\Models\PharmacySale;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PharmacySaleApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('pharmacy_sale_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PharmacySaleResource(PharmacySale::with(['patient', 'ipd'])->get());
    }

    public function store(StorePharmacySaleRequest $request)
    {
        $pharmacySale = PharmacySale::create($request->all());

        return (new PharmacySaleResource($pharmacySale))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(PharmacySale $pharmacySale)
    {
        abort_if(Gate::denies('pharmacy_sale_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PharmacySaleResource($pharmacySale->load(['patient', 'ipd']));
    }

    public function update(UpdatePharmacySaleRequest $request, PharmacySale $pharmacySale)
    {
        $pharmacySale->update($request->all());

        return (new PharmacySaleResource($pharmacySale))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(PharmacySale $pharmacySale)
    {
        abort_if(Gate::denies('pharmacy_sale_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySale->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
