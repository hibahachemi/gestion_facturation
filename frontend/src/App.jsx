import React from 'react';
import './App.css'
import AccueilPublic from "./AccueilPublic"
//import ListeGuide from "./ListeGuide.jsx";
import Login from "./Login"
//import ProfilGuide from "./ProfilGuide.jsx";
import Register from "./Register"
import Logout from "./Logout"
//import Reservation from "./Reservation.jsx";
import TouristePage from "./TouristePage";
import { BrowserRouter as Router, Routes, Route } from "react-router-dom"

function App() {
  

  return (
   <Router>
      <Routes>

        <Route path="/" element={<AccueilPublic />} />
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/logout" element={<Logout />} />
     

        <Route path="/touriste" element={<TouristePage />} />
      </Routes>
    </Router>
        
        
         
    
 
  )
}

export default App
