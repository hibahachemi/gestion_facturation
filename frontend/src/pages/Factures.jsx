import { useEffect,useState } from "react"
import API from "../services/api"

function Factures(){

const [factures,setFactures] = useState([])

useEffect(()=>{

fetchFactures()

},[])

const fetchFactures = async()=>{

const res = await API.get("/factures")

setFactures(res.data)

}

const deleteFacture = async(id)=>{

if(confirm("Supprimer facture ?")){

await API.delete(`/factures/${id}`)

fetchFactures()

}

}

return(

<div className="container">

<h2>Factures</h2>

<table>

<thead>

<tr>

<th>Référence</th>
<th>Client</th>
<th>Date</th>
<th>Total</th>
<th>PDF</th>
<th>Action</th>

</tr>

</thead>

<tbody>

{factures.map(f=>(

<tr key={f.id}>

<td>{f.reference}</td>

<td>{f.client.nom}</td>

<td>{f.date}</td>

<td>{f.total_ttc} €</td>

<td>

<button
onClick={()=>window.open(
`http://127.0.0.1:8000/api/factures/${f.id}/pdf`
)}
>

PDF

</button>

</td>

<td>

<button
onClick={()=>deleteFacture(f.id)}
>

Supprimer

</button>

</td>

</tr>

))}

</tbody>

</table>

</div>

)

}

export default Factures