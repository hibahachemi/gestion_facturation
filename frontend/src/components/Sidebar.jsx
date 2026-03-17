import { Link } from "react-router-dom"

function Sidebar(){

return(

<div className="sidebar">

<h2 className="logo">Gestion Facturation</h2>

<nav>

<Link to="/dashboard">Dashboard</Link>

<Link to="/clients">Clients</Link>

<Link to="/produits">Produits</Link>

<Link to="/factures">Factures</Link>

<Link to="/create-facture">Créer Facture</Link>

</nav>

</div>

)

}

export default Sidebar