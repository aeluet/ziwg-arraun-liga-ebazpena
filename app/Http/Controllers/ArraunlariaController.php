<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArraunlariaRequest;
use App\Http\Requests\UpdateArraunlariaRequest;
use App\Models\Arraunlaria;
use App\Models\Kategoria;
use App\Models\Kluba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArraunlariaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $arraunlariak = Arraunlaria::all();

        return view('arraunlariak.index', compact('arraunlariak'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $kategoriak = Kategoria::all();
        $klubak = Kluba::all();

        return view('arraunlariak.create', compact('kategoriak', 'klubak'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArraunlariaRequest $request): RedirectResponse
    {
        $datuak = $request->validated();

        if ($request->hasFile('argazkia')) {
            $datuak['argazkia'] = $request->file('argazkia')->store('arraunlariak', 'public');
        }

        Arraunlaria::create($datuak);

        return redirect()->route('arraunlariak.index')->with('success', 'Arraunlaria sortu da.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Arraunlaria $arraunlaria): View
    {
        return view('arraunlariak.show', compact('arraunlaria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Arraunlaria $arraunlaria): View
    {
        $kategoriak = Kategoria::all();
        $klubak = Kluba::all();

        return view('arraunlariak.edit', compact('arraunlaria', 'kategoriak', 'klubak'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArraunlariaRequest $request, Arraunlaria $arraunlaria): RedirectResponse
    {
        $datuak = $request->validated();

        if ($request->hasFile('argazkia')) {
            if ($arraunlaria->argazkia) {
                Storage::disk('public')->delete($arraunlaria->argazkia);
            }

            $datuak['argazkia'] = $request->file('argazkia')->store('arraunlariak', 'public');
        } else {
            unset($datuak['argazkia']);
        }

        $arraunlaria->update($datuak);

        return redirect()->route('arraunlariak.index')->with('success', 'Arraunlaria eguneratu da.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arraunlaria $arraunlaria): RedirectResponse
    {
        Gate::authorize('delete', $arraunlaria);

        if ($arraunlaria->argazkia) {
            Storage::disk('public')->delete($arraunlaria->argazkia);
        }

        $arraunlaria->delete();

        return redirect()->route('arraunlariak.index')->with('success', 'Arraunlaria ezabatu da.');
    }
}
