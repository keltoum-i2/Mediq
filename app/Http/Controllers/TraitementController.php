<?php

namespace App\Http\Controllers;

use App\Models\Traitement;
use Illuminate\Http\Request;

class TraitementController extends Controller
{
    // LISTE DES TRAITEMENTS
    public function index()
    {
        $traitements = Traitement::where('patient_id', auth()->id())->get();
        return view('patient.traitements.index', compact('traitements'));
    }

    // FORMULAIRE AJOUT
    public function create()
    {
        return view('patient.traitements.create');
    }

    // ENREGISTRER UN TRAITEMENT
    public function store(Request $request)
    {
        $request->validate([
            'nom_medicament' => 'required|string',
            'dosage' => 'required|string',
            'heure_prise' => 'required',
            'important' => 'nullable|boolean',
        ]);

        Traitement::create([
            'patient_id' => auth()->id(),
            'nom_medicament' => $request->nom_medicament,
            'dosage' => $request->dosage,
            'heure_prise' => $request->heure_prise,
            'important' => $request->important ? 1 : 0,
        ]);

        return redirect()->route('traitements.index')->with('success', 'Traitement ajouté.');
    }

    // FORMULAIRE EDIT
    public function edit($id)
    {
        $traitement = Traitement::where('patient_id', auth()->id())
                                ->where('id', $id)
                                ->firstOrFail();
        return view('patient.traitements.edit', compact('traitement'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom_medicament' => 'required|string',
            'dosage' => 'required|string',
            'heure_prise' => 'required',
            'important' => 'nullable|boolean',
        ]);

        $traitement = Traitement::where('patient_id', auth()->id())
                                ->where('id', $id)
                                ->firstOrFail();

        $traitement->update([
            'nom_medicament' => $request->nom_medicament,
            'dosage' => $request->dosage,
            'heure_prise' => $request->heure_prise,
            'important' => $request->important ? 1 : 0,
        ]);

        return redirect()->route('traitements.index')->with('success', 'Traitement modifié.');
    }

    // DELETE
    public function destroy($id)
    {
        $traitement = Traitement::where('patient_id', auth()->id())
                                ->where('id', $id)
                                ->firstOrFail();
        $traitement->delete();

        return redirect()->route('traitements.index')->with('success', 'Traitement supprimé.');
    }
    // MARQUER COMME PRIS
    public function markAsTaken($id)
    {
        $traitement = Traitement::findOrFail($id);

        // s'assurer que seul le patient peut marquer son traitement
        if ($traitement->patient_id != auth()->id()) {
            abort(403, "Accès refusé.");
        }

        $traitement->pris = true;
        $traitement->save();

        return redirect()->back()->with('success', 'Traitement marqué comme pris.');
    }

}
 