import { useState,useEffect } from "react"
import axios from "axios"

function Produits(){

const [produits,setProduits] = useState([])
const [showForm,setShowForm] = useState(false)

const [nom,setNom] = useState("")
const [reference,setReference] = useState("")
const [prix,setPrix] = useState("")
const [tva,setTva] = useState("")

useEffect(()=>{
fetchProduits()
},[])

const fetchProduits = async()=>{

const res = await axios.get("http://127.0.0.1:8000/api/produits")
setProduits(res.data)

}

const addProduit = async(e)=>{

e.preventDefault()

await axios.post("http://127.0.0.1:8000/api/produits",{
nom,
reference,
prix,
tva
})

setNom("")
setReference("")
setPrix("")
setTva("")
setShowForm(false)

fetchProduits()

}

return(

<div className="page">

<h2>Produits</h2>

<button onClick={()=>setShowForm(true)}>
Ajouter Produit
</button>

{/* formulaire */}

{showForm && (

<form className="form" onSubmit={addProduit}>

<input
placeholder="Nom produit"
value={nom}
onChange={(e)=>setNom(e.target.value)}
required
/>

<input
placeholder="Référence"
value={reference}
onChange={(e)=>setReference(e.target.value)}
required
/>

<input
type="number"
placeholder="Prix"
value={prix}
onChange={(e)=>setPrix(e.target.value)}
required
/>

<input
type="number"
placeholder="TVA %"
value={tva}
onChange={(e)=>setTva(e.target.value)}
required
/>

<button type="submit">
Enregistrer
</button>

<button
type="button"
onClick={()=>setShowForm(false)}
>
Annuler
</button>

</form>

)}

{/* cards produits */}

<div className="cards">

{produits.map(p=>(

<div className="card" key={p.id}>

<h3>{p.nom}</h3>

<p>Ref: {p.reference}</p>

<p>Prix: {p.prix} DH</p>

<p>TVA: {p.tva}%</p>

</div>

))}

</div>

</div>

)

}

export default Produits