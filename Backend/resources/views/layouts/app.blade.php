<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Guide Fès</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background: #f5f7fb;
}

.navbar{
background: linear-gradient(90deg,#0d6efd,#0dcaf0);
}

.card{
border:none;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.btn-primary{
border-radius:10px;
}

.table{
border-radius:10px;
overflow:hidden;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand fw-bold" href="/">Guide Fès</a>

<div>

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="/guides">Guides</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/touristes">Touristes</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/reservations">Réservations</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/admins">Admins</a>
</li>

</ul>

</div>

</div>
</nav>

<div class="container mt-4">

@yield('content')

</div>

</body>
</html>