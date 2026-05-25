<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function index()
    {
        $avis = Avis::with('voyageur', 'trajet')->get();
        return response()->json($avis);
    }

    public function store(Request $request)
    {
        $request->validate([
            'voyageur_id' => 'required|exists:voyageurs,id',
            'trajet_id' => 'required|exists:trajets,id',
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string',
            'date_avis' => 'required|date',
        ]);

        $avis = Avis::create($request->all());
        return response()->json($avis, 201);
    }

    public function show($id)
    {
        $avis = Avis::with('voyageur', 'trajet')->findOrFail($id);
        return response()->json($avis);
    }

    public function update(Request $request, $id)
    {
        $avis = Avis::findOrFail($id);
        $avis->update($request->all());
        return response()->json($avis);
    }

    public function destroy($id)
    {
        $avis = Avis::findOrFail($id);
        $avis->delete();
        return response()->json(null, 204);
    }
}