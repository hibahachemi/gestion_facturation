import { BrowserRouter as Router, Routes, Route } from "react-router-dom"

import AccueilPublic from "./pages/AccueilPublic"
import Login from "./pages/Login"
import Register from "./pages/Register"

import DashboardLayout from "./components/DashboardLayout"

import Dashboard from "./pages/Dashboard"
import Clients from "./pages/Clients"
import Produits from "./pages/Produits"
import Factures from "./pages/Factures"
import CreateFacture from "./pages/CreerFacture"

function App(){

return(

<Router>

<Routes>

{/* Public pages */}

<Route path="/" element={<AccueilPublic />} />

<Route path="/login" element={<Login />} />

<Route path="/register" element={<Register />} />


{/* Dashboard layout with sidebar */}

<Route path="/" element={<DashboardLayout />}>

<Route path="dashboard" element={<Dashboard />} />

<Route path="clients" element={<Clients />} />

<Route path="produits" element={<Produits />} />

<Route path="factures" element={<Factures />} />

<Route path="create-facture" element={<CreateFacture />} />

</Route>

</Routes>

</Router>

)

}

export default App