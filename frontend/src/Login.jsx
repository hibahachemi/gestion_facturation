import React from 'react';
import "./Style/Login.css";
import API from "./services/api";
import { useState } from "react";
import { useNavigate, Link } from "react-router-dom";


function Login() {
  const navigate = useNavigate();
  const [form, setForm] = useState({
    email: "",
    password: "",
  });

  const [errors, setErrors] = useState(null);
  const [loading, setLoading] = useState(false);

  const handleChange = (e) => {
    setForm({
      ...form,
      [e.target.name]: e.target.value,
    });
  };

  const redirectByRole = (role) => {
    if (role === "touriste") return "/touriste";
    if (role === "guide") return "/guide";
    if (role === "admin") return "/dashboard";
    return "/";
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErrors(null);
    setLoading(true);

    try {
      const res = await API.post("/login", form);

   
      localStorage.setItem("token", res.data.token);
      localStorage.setItem("user", JSON.stringify(res.data.user));
      localStorage.setItem("role", res.data.user.role);

      
      navigate(redirectByRole(res.data.user.role));

    } catch (err) {
      if (err.response?.data?.errors) {
        setErrors(err.response.data.errors);
      } else {
        setErrors({ general: ["Email ou mot de passe incorrect"] });
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="auth-container">
      <form onSubmit={handleSubmit} className="auth-form">

        <h2>Connexion</h2>

        {errors?.general && (
          <p className="error">{errors.general[0]}</p>
        )}

        <input
          type="email"
          name="email"
          placeholder="Email"
          onChange={handleChange}
        />
        {errors?.email && <span className="error">{errors.email[0]}</span>}

        <input
          type="password"
          name="password"
          placeholder="Mot de passe"
          onChange={handleChange}
        />
        {errors?.password && <span className="error">{errors.password[0]}</span>}

        <button disabled={loading}>
          {loading ? "Connexion..." : "Se connecter"}
        </button>

        <p>
          Pas de compte ? <Link to="/register">S'inscrire</Link>
        </p>

      </form>
    </div>
  );
}

export default Login;