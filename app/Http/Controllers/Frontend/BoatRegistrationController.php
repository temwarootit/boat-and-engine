<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyBoatRegistrationRequest;
use App\Http\Requests\StoreBoatRegistrationRequest;
use App\Http\Requests\UpdateBoatRegistrationRequest;
use App\Models\BoatRegistration;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BoatRegistrationController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('boat_registration_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $boatRegistrations = BoatRegistration::all();

        return view('frontend.boatRegistrations.index', compact('boatRegistrations'));
    }

    public function create()
    {
        abort_if(Gate::denies('boat_registration_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.boatRegistrations.create');
    }

    public function store(StoreBoatRegistrationRequest $request)
    {
        $boatRegistration = BoatRegistration::create($request->all());

        return redirect()->route('frontend.boat-registrations.index');
    }

    public function edit(BoatRegistration $boatRegistration)
    {
        abort_if(Gate::denies('boat_registration_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.boatRegistrations.edit', compact('boatRegistration'));
    }

    public function update(UpdateBoatRegistrationRequest $request, BoatRegistration $boatRegistration)
    {
        $boatRegistration->update($request->all());

        return redirect()->route('frontend.boat-registrations.index');
    }

    public function show(BoatRegistration $boatRegistration)
    {
        abort_if(Gate::denies('boat_registration_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.boatRegistrations.show', compact('boatRegistration'));
    }

    public function destroy(BoatRegistration $boatRegistration)
    {
        abort_if(Gate::denies('boat_registration_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $boatRegistration->delete();

        return back();
    }

    public function massDestroy(MassDestroyBoatRegistrationRequest $request)
    {
        $boatRegistrations = BoatRegistration::find(request('ids'));

        foreach ($boatRegistrations as $boatRegistration) {
            $boatRegistration->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
