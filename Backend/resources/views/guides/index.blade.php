<!DOCTYPE html>
<html>
<head>
    <title>Liste des Guides</title>
</head>
<body>
    <h1>Guides</h1>
    <ul>
        @foreach($guides as $guide)
            <li>{{ $guide->nom }} {{ $guide->prenom }} - {{ $guide->ville }} - {{ $guide->deplome }}</li>
        @endforeach
    </ul>
</body>
</html>