import { useState } from "react"
import axios from "axios"
import { useNavigate } from "react-router-dom"

function Register(){

const [email,setEmail] = useState("")
const [password,setPassword] = useState("")

const navigate = useNavigate()

const handleSubmit = async (e) => {

e.preventDefault()

try{

const res = await axios.post(
"http://127.0.0.1:8000/api/register",
{
email,
password
}
)

console.log(res.data)

navigate("/login")

}catch(error){

console.log(error)

alert("Erreur inscription")

}

}

return(

<div className="auth-container">

<h2>Créer un compte</h2>

<form onSubmit={handleSubmit}>

<input
type="email"
placeholder="Email"
value={email}
onChange={(e)=>setEmail(e.target.value)}
/>

<input
type="password"
placeholder="Mot de passe"
value={password}
onChange={(e)=>setPassword(e.target.value)}
/>

<button type="submit">
Créer compte
</button>

</form>

</div>

)

}

export default Register