import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import "./style/Login.css";
import "./style/Register.css";
import "./style/Logout.css";

import App from './App.jsx'

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <App />
  </StrictMode>,
)
