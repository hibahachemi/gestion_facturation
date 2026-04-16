@extends('layouts.app')

@section('content')

<div class="card p-4">

<h3>Ajouter Touriste</h3>

<form action="/touristes" method="POST">

@csrf

<div class="mb-3">
<label>Nom</label>
<input type="text" name="nom" class="form-control">
</div>

<div class="mb-3">
<label>Prénom</label>
<input type="text" name="prenom" class="form-control">
</div>

<div class="mb-3">
<label>Téléphone</label>
<input type="text" name="telephone" class="form-control">
</div>

<div class="mb-3">
<label>Ville</label>
<input type="text" name="ville" class="form-control">
</div>

<div class="mb-3">
<label>Utilisateur ID</label>
<input type="number" name="utilisateurs_id" class="form-control">
</div>

<button class="btn btn-primary">
Ajouter
</button>

</form>

</div>

@endsection