import { Link } from "react-router-dom"

function AccueilPublic(){

return(

<div className="home">

{/* HERO */}

<div className="hero">

<h1>Bienvenue sur FacturePro</h1>

<p>
La solution simple et professionnelle pour gérer vos clients,
produits et factures.
</p>

<div className="hero-buttons">

<Link to="/register">
<button className="btn-light">Créer un compte</button>
</Link>

<Link to="/login">
<button>Connexion</button>
</Link>

</div>

</div>


{/* FEATURES */}

<div className="features">

<h2>Pourquoi choisir FacturePro ?</h2>

<div className="feature-cards">

<div className="feature-card">
<h3>Gestion des clients</h3>
<p>
Ajoutez, modifiez et gérez facilement tous vos clients.
</p>
</div>

<div className="feature-card">
<h3>Gestion des produits</h3>
<p>
Organisez vos produits avec prix et catégories.
</p>
</div>

<div className="feature-card">
<h3>Création de factures</h3>
<p>
Créez des factures professionnelles en quelques clics.
</p>
</div>

<div className="feature-card">
<h3>Factures PDF</h3>
<p>
Téléchargez vos factures en PDF avec tous les détails.
</p>
</div>

</div>

</div>


{/* CTA */}

<div className="cta">

<h2>Commencez avec FacturePro dès maintenant</h2>

<p>
Créez votre compte gratuitement et gérez votre facturation facilement.
</p>

<Link to="/register">
<button className="btn-light">
Créer un compte
</button>
</Link>

</div>

</div>

)

}

export default AccueilPublic