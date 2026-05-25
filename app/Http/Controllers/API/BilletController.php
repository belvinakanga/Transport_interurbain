<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Billet;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BilletController extends Controller
{
    public function index()
    {
        $billets = Billet::with('reservation')->get();
        return response()->json($billets);
    }

    public function store(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'date_emission' => 'required|date',
        ]);

        $billet = Billet::create([
            'reservation_id' => $request->reservation_id,
            'code_qr' => Str::random(20), // génère un code aléatoire (à remplacer par vrai QR)
            'date_emission' => $request->date_emission,
        ]);

        return response()->json($billet, 201);
    }

    public function show($id)
    {
        $billet = Billet::with('reservation')->findOrFail($id);
        return response()->json($billet);
    }

    public function update(Request $request, $id)
    {
        $billet = Billet::findOrFail($id);
        $billet->update($request->all());
        return response()->json($billet);
    }

    public function destroy($id)
    {
        $billet = Billet::findOrFail($id);
        $billet->delete();
        return response()->json(null, 204);
    }
}