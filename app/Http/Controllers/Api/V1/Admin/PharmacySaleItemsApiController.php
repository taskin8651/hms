<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePharmacySaleItemRequest;
use App\Http\Requests\UpdatePharmacySaleItemRequest;
use App\Http\Resources\Admin\PharmacySaleItemResource;
use App\Models\PharmacySaleItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PharmacySaleItemsApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('pharmacy_sale_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PharmacySaleItemResource(PharmacySaleItem::with(['pharmacy_sale', 'medicine'])->get());
    }

    public function store(StorePharmacySaleItemRequest $request)
    {
        $pharmacySaleItem = PharmacySaleItem::create($request->all());

        return (new PharmacySaleItemResource($pharmacySaleItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(PharmacySaleItem $pharmacySaleItem)
    {
        abort_if(Gate::denies('pharmacy_sale_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PharmacySaleItemResource($pharmacySaleItem->load(['pharmacy_sale', 'medicine']));
    }

    public function update(UpdatePharmacySaleItemRequest $request, PharmacySaleItem $pharmacySaleItem)
    {
        $pharmacySaleItem->update($request->all());

        return (new PharmacySaleItemResource($pharmacySaleItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(PharmacySaleItem $pharmacySaleItem)
    {
        abort_if(Gate::denies('pharmacy_sale_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySaleItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
