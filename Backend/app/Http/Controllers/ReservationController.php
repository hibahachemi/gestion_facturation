<?php

namespace App\Http\Controllers;

use App\Model\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Afficher toutes les réservations
    public function index()
    {
        $reservations = Reservation::with(['guide', 'touriste'])->get();
        return response()->json($reservations);
    }

    // Afficher une réservation spécifique
    public function show($id)
    {
        $reservation = Reservation::with(['guide', 'touriste'])->find($id);
        if (!$reservation) {
            return response()->json(['message' => 'Réservation non trouvée'], 404);
        }
        return response()->json($reservation);
    }

    // Créer une nouvelle réservation
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'date_reservations' => 'required|date',
            'heure_reservations' => 'required',
            'ville' => 'required|string|max:100',
            'guides_id' => 'required|exists:guides,id',
            'touristes_id' => 'required|exists:touristes,id',
        ]);

        $reservation = Reservation::create($validatedData);

        return response()->json([
            'message' => 'Réservation créée avec succès',
            'reservation' => $reservation
        ], 201);
    }

    // Mettre à jour une réservation
    public function update(Request $request, $id)
    {
        $reservation = Reservation::find($id);
        if (!$reservation) {
            return response()->json(['message' => 'Réservation non trouvée'], 404);
        }

        $validatedData = $request->validate([
            'date_reservations' => 'sometimes|required|date',
            'heure_reservations' => 'sometimes|required',
            'ville' => 'sometimes|required|string|max:100',
            'guides_id' => 'sometimes|required|exists:guides,id',
            'touristes_id' => 'sometimes|required|exists:touristes,id',
        ]);

        $reservation->update($validatedData);

        return response()->json([
            'message' => 'Réservation mise à jour avec succès',
            'reservation' => $reservation
        ]);
    }

    // Supprimer une réservation
    public function destroy($id)
    {
        $reservation = Reservation::find($id);
        if (!$reservation) {
            return response()->json(['message' => 'Réservation non trouvée'], 404);
        }

        $reservation->delete();

        return response()->json(['message' => 'Réservation supprimée avec succès']);
    }
}