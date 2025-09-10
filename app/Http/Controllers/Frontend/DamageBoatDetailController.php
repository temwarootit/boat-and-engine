<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyDamageBoatDetailRequest;
use App\Http\Requests\StoreDamageBoatDetailRequest;
use App\Http\Requests\UpdateDamageBoatDetailRequest;
use App\Models\DamageBoatDetail;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DamageBoatDetailController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('damage_boat_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $damageBoatDetails = DamageBoatDetail::all();

        return view('frontend.damageBoatDetails.index', compact('damageBoatDetails'));
    }

    public function create()
    {
        abort_if(Gate::denies('damage_boat_detail_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.damageBoatDetails.create');
    }

    public function store(StoreDamageBoatDetailRequest $request)
    {
        $damageBoatDetail = DamageBoatDetail::create($request->all());

        return redirect()->route('frontend.damage-boat-details.index');
    }

    public function edit(DamageBoatDetail $damageBoatDetail)
    {
        abort_if(Gate::denies('damage_boat_detail_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.damageBoatDetails.edit', compact('damageBoatDetail'));
    }

    public function update(UpdateDamageBoatDetailRequest $request, DamageBoatDetail $damageBoatDetail)
    {
        $damageBoatDetail->update($request->all());

        return redirect()->route('frontend.damage-boat-details.index');
    }

    public function show(DamageBoatDetail $damageBoatDetail)
    {
        abort_if(Gate::denies('damage_boat_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.damageBoatDetails.show', compact('damageBoatDetail'));
    }

    public function destroy(DamageBoatDetail $damageBoatDetail)
    {
        abort_if(Gate::denies('damage_boat_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $damageBoatDetail->delete();

        return back();
    }

    public function massDestroy(MassDestroyDamageBoatDetailRequest $request)
    {
        $damageBoatDetails = DamageBoatDetail::find(request('ids'));

        foreach ($damageBoatDetails as $damageBoatDetail) {
            $damageBoatDetail->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
