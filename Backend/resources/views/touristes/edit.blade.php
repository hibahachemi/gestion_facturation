@extends('layouts.app')

@section('content')

<div class="card p-4">

<h3>Modifier Touriste</h3>

<form action="/touristes/{{ $touriste->id }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Nom</label>
<input type="text"
name="nom"
value="{{ $touriste->nom }}"
class="form-control">
</div>

<div class="mb-3">
<label>Prénom</label>
<input type="text"
name="prenom"
value="{{ $touriste->prenom }}"
class="form-control">
</div>

<div class="mb-3">
<label>Téléphone</label>
<input type="text"
name="telephone"
value="{{ $touriste->telephone }}"
class="form-control">
</div>

<div class="mb-3">
<label>Ville</label>
<input type="text"
name="ville"
value="{{ $touriste->ville }}"
class="form-control">
</div>

<button class="btn btn-success">
Modifier
</button>

</form>

</div>

@endsection