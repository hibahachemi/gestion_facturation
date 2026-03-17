<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<style>

body{
font-family: DejaVu Sans;
font-size:14px;
}

.header{

display:flex;
justify-content:space-between;
margin-bottom:30px;

}

.entreprise{

width:50%;

}

.facture-info{

text-align:right;

}

table{

width:100%;
border-collapse:collapse;
margin-top:20px;

}

th,td{

border:1px solid #ddd;
padding:8px;
text-align:center;

}

th{

background:#f2f2f2;

}

.total{

margin-top:20px;
width:300px;
float:right;

}

.footer{

margin-top:80px;
text-align:center;
font-size:12px;

}

</style>

</head>

<body>

<div class="header">

<div class="entreprise">

<h2>Mon Entreprise</h2>

<p>

Adresse entreprise<br>
Téléphone : 0600000000<br>
Email : contact@entreprise.com

</p>

</div>

<div class="facture-info">

<h2>FACTURE</h2>

<p>

Numéro : {{ $facture->reference }}<br>

Date : {{ $facture->date }}

</p>

</div>

</div>

<hr>

<h3>Client</h3>

<p>

Nom : {{ $facture->client->nom }}<br>

Email : {{ $facture->client->email }}<br>

Téléphone : {{ $facture->client->telephone }}<br>

Adresse : {{ $facture->client->adresse }}

</p>

<table>

<thead>

<tr>

<th>Produit</th>
<th>Quantité</th>
<th>Prix HT</th>
<th>TVA</th>
<th>Total</th>

</tr>

</thead>

<tbody>

@foreach($facture->details as $d)

<tr>

<td>{{ $d->produit->nom }}</td>

<td>{{ $d->quantite }}</td>

<td>{{ $d->prix }} €</td>

<td>{{ $d->tva }} %</td>

<td>{{ $d->quantite * $d->prix }} €</td>

</tr>

@endforeach

</tbody>

</table>

<div class="total">

<p>Total HT : {{ $facture->total_ht }} €</p>

<p>TVA : {{ $facture->total_tva }} €</p>

<h3>Total TTC : {{ $facture->total_ttc }} €</h3>

</div>

<div class="footer">

<p>

Merci pour votre confiance

</p>

</div>

</body>

</html>