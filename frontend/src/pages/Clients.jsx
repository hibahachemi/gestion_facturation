import { useState, useEffect } from "react"
import axios from "axios"

function Clients(){

const [clients,setClients] = useState([])
const [showForm,setShowForm] = useState(false)

const [nom,setNom] = useState("")
const [email,setEmail] = useState("")
const [telephone,setTelephone] = useState("")
const [entreprise,setEntreprise] = useState("")

useEffect(()=>{
fetchClients()
},[])

const fetchClients = async()=>{

const res = await axios.get("http://127.0.0.1:8000/api/clients")
setClients(res.data)

}

const addClient = async(e)=>{

e.preventDefault()

await axios.post("http://127.0.0.1:8000/api/clients",{
nom,
email,
telephone,
entreprise
})

setNom("")
setEmail("")
setTelephone("")
setEntreprise("")
setShowForm(false)

fetchClients()

}

return(

<div className="page">

<h2>Clients</h2>

<button onClick={()=>setShowForm(true)}>
Ajouter Client
</button>

{/* formulaire */}

{showForm && (

<form className="form" onSubmit={addClient}>

<input
placeholder="Nom"
value={nom}
onChange={(e)=>setNom(e.target.value)}
required
/>

<input
placeholder="Email"
value={email}
onChange={(e)=>setEmail(e.target.value)}
required
/>

<input
placeholder="Téléphone"
value={telephone}
onChange={(e)=>setTelephone(e.target.value)}
/>

<input
placeholder="Entreprise"
value={entreprise}
onChange={(e)=>setEntreprise(e.target.value)}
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

{/* cards clients */}

<div className="cards">

{clients.map(client=>(

<div className="card" key={client.id}>

<h3>{client.nom}</h3>

<p>{client.email}</p>

<p>{client.telephone}</p>

<p>{client.entreprise}</p>

</div>

))}

</div>

</div>

)

}

export default Clients