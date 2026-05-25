<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Trajet;
use App\Models\Paiement;
use App\Models\Billet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('voyageur', 'trajet', 'paiement', 'billet')->get();
        return response()->json($reservations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'trajet_id' => 'required|exists:trajets,id',
            'nombre_places' => 'required|integer|min:1',
            'mode_operation' => 'required|string|in:réservation,achat direct',
        ]);

        $trajet = Trajet::findOrFail($request->trajet_id);

        // Vérification des places disponibles
        if ($trajet->places_disponibles < $request->nombre_places) {
            return response()->json(['error' => 'Places insuffisantes'], 400);
        }

        // Règle : les réservations ne sont possibles que 72h avant le départ
        if ($request->mode_operation === 'réservation') {
            $depart = Carbon::parse($trajet->date_depart . ' ' . $trajet->heure_depart);
            $now = Carbon::now();
            $heuresRestantes = $now->diffInHours($depart, false); // false = différence absolue

            if ($heuresRestantes < 72) {
                return response()->json([
                    'error' => 'Les réservations ne sont possibles que jusqu\'à 72 heures avant le départ. Veuillez effectuer un achat direct.'
                ], 400);
            }
        }

        DB::beginTransaction();

        try {
            // Récupérer le voyageur associé à l'utilisateur connecté
            $user = $request->user();
            $voyageur = $user->voyageur;

            if (!$voyageur) {
                return response()->json(['error' => 'Aucun profil voyageur associé à cet utilisateur'], 400);
            }

            // 1. Créer la réservation
            $reservation = Reservation::create([
                'voyageur_id' => $voyageur->id,
                'trajet_id' => $request->trajet_id,
                'date_reservation' => now()->toDateString(),
                'statut_reservation' => 'confirmée',
                'nombre_places' => $request->nombre_places,
                'mode_operation' => $request->mode_operation,
            ]);

            // 2. Décrémenter les places du trajet
            $trajet->decrement('places_disponibles', $request->nombre_places);

            // 3. Créer le paiement
            $montant = $trajet->prix * $request->nombre_places;
            $paiement = Paiement::create([
                'reservation_id' => $reservation->id,
                'montant' => $montant,
                'methode_paiement' => 'Mobile Money',
                'date_paiement' => now()->toDateString(),
            ]);

            // 4. Générer un code QR unique
            $code_qr = Str::random(32);
            $billet = Billet::create([
                'reservation_id' => $reservation->id,
                'code_qr' => $code_qr,
                'date_emission' => now()->toDateString(),
            ]);

            DB::commit();

            // Charger les relations pour la réponse
            $reservation->load('paiement', 'billet');

            return response()->json($reservation, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Erreur lors de la réservation : ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $reservation = Reservation::with('voyageur', 'trajet', 'paiement', 'billet')->findOrFail($id);
        return response()->json($reservation);
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update($request->all());
        return response()->json($reservation);
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        return response()->json(null, 204);
    }
}