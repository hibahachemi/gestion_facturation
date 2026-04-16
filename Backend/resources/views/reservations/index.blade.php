<!DOCTYPE html>
<html>
<head>
    <title>Liste des Réservations</title>
</head>
<body>
    <h1>Réservations</h1>
    <ul>
        @foreach($reservations as $reservation)
            <li>
                {{ $reservation->date_reservations }} à {{ $reservation->heure_reservations }},
                Ville: {{ $reservation->ville }},
                Guide: {{ $reservation->guide->nom ?? 'N/A' }},
                Touriste: {{ $reservation->touriste->nom ?? 'N/A' }}
            </li>
        @endforeach
    </ul>
</body>
</html>