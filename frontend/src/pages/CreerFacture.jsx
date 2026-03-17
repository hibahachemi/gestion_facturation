import { useEffect,useState } from "react"
import API from "../services/api"

function CreateFacture(){

const [clients,setClients] = useState([])
const [produits,setProduits] = useState([])

const [clientId,setClientId] = useState("")
const [items,setItems] = useState([])

const [totalHT,setTotalHT] = useState(0)
const [totalTVA,setTotalTVA] = useState(0)
const [totalTTC,setTotalTTC] = useState(0)

useEffect(()=>{

fetchClients()
fetchProduits()

},[])

const fetchClients = async()=>{

const res = await API.get("/clients")
setClients(res.data)

}

const fetchProduits = async()=>{

const res = await API.get("/produits")
setProduits(res.data)

}

const addProduit = ()=>{

setItems([...items,{
produit_id:"",
quantite:1,
prix:0,
tva:20
}])

}

const updateItem = (index,field,value)=>{

let newItems = [...items]

newItems[index][field] = value

if(field === "produit_id"){

const produit = produits.find(p=>p.id == value)

if(produit){

newItems[index].prix = produit.prix
newItems[index].tva = produit.tva

}

}

setItems(newItems)

calculateTotal(newItems)

}

const calculateTotal = (data)=>{

let ht = 0
let tva = 0

data.forEach(i=>{

let lineHT = i.prix * i.quantite
let lineTVA = lineHT * (i.tva/100)

ht += lineHT
tva += lineTVA

})

setTotalHT(ht)
setTotalTVA(tva)
setTotalTTC(ht+tva)

}

const saveFacture = async()=>{

await API.post("/factures",{

client_id:clientId,
produits:items,
total_ht:totalHT,
total_tva:totalTVA,
total_ttc:totalTTC

})

alert("Facture créée")

setItems([])

}

return(

<div className="container">

<h2>Créer Facture</h2>

<select onChange={(e)=>setClientId(e.target.value)}>

<option>Choisir Client</option>

{clients.map(c=>(

<option key={c.id} value={c.id}>
{c.nom}
</option>

))}

</select>

<button onClick={addProduit}>
Ajouter produit
</button>

<table>

<thead>

<tr>

<th>Produit</th>
<th>Quantité</th>
<th>Prix</th>
<th>TVA</th>

</tr>

</thead>

<tbody>

{items.map((item,index)=>(

<tr key={index}>

<td>

<select
onChange={(e)=>updateItem(index,"produit_id",e.target.value)}
>

<option>Produit</option>

{produits.map(p=>(

<option key={p.id} value={p.id}>
{p.nom}
</option>

))}

</select>

</td>

<td>

<input
type="number"
value={item.quantite}
onChange={(e)=>updateItem(index,"quantite",e.target.value)}
/>

</td>

<td>

<input
type="number"
value={item.prix}
onChange={(e)=>updateItem(index,"prix",e.target.value)}
/>

</td>

<td>

{item.tva} %

</td>

</tr>

))}

</tbody>

</table>

<h3>Total HT : {totalHT} €</h3>

<h3>TVA : {totalTVA} €</h3>

<h2>Total TTC : {totalTTC} €</h2>

<button onClick={saveFacture}>
Créer Facture
</button>

</div>

)

}

export default CreateFacture