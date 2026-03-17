import { useState } from "react"
import axios from "axios"
import { useNavigate } from "react-router-dom"

function Login(){

const [email,setEmail] = useState("")
const [password,setPassword] = useState("")

const navigate = useNavigate()

const handleSubmit = async (e) => {

e.preventDefault()

try{

await axios.post("http://127.0.0.1:8000/api/login",{
email,
password
})

navigate("/dashboard")

}catch(error){

console.log(error.response.data)
alert("Erreur login")

}

}

return(

<div className="auth-container">

<h2>Connexion</h2>

<form onSubmit={handleSubmit}>

<input
type="email"
placeholder="Email"
value={email}
onChange={(e)=>setEmail(e.target.value)}
required
/>

<input
type="password"
placeholder="Mot de passe"
value={password}
onChange={(e)=>setPassword(e.target.value)}
required
/>

<button type="submit">
Se connecter
</button>

</form>

</div>

)

}

export default Login