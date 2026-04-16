import React from "react";
import "./style/Register.css";
import { useState } from "react";
import { useNavigate, Link } from "react-router-dom";
import API from "./services/api";

function Register() {
  const navigate = useNavigate();

  const [form, setForm] = useState({
    email: "",
    password: "",
    role: "touriste",
  });

  const [errors, setErrors] = useState({});
  const [loading, setLoading] = useState(false);

  // handle input
  const handleChange = (e) => {
    setForm({
      ...form,
      [e.target.name]: e.target.value,
    });
  };

  // submit
  const handleSubmit = async (e) => {
    e.preventDefault();
    setErrors({});
    setLoading(true);

    // validation simple
    if (!form.email || !form.password) {
      setErrors({ general: ["Tous les champs sont obligatoires"] });
      setLoading(false);
      return;
    }

    if (form.password.length < 6) {
      setErrors({ password: ["Mot de passe doit contenir au moins 6 caractères"] });
      setLoading(false);
      return;
    }

    try {
      await API.post("/register", form);

      alert("Compte créé avec succès !");
      navigate("/");

    } catch (err) {
      console.log(err.response?.data); // 🔥 debug

      if (err.response?.data?.errors) {
        setErrors(err.response.data.errors);
      } else {
        setErrors({ general: ["Erreur lors de l'inscription"] });
      }

    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="auth-container">
      <form onSubmit={handleSubmit} className="auth-form">

        <h2>Inscription</h2>

        {errors.general && <p className="error">{errors.general[0]}</p>}

        <input
          type="email"
          name="email"
          placeholder="Email"
          onChange={handleChange}
        />
        {errors.email && <span className="error">{errors.email[0]}</span>}

        <input
          type="password"
          name="password"
          placeholder="Mot de passe"
          onChange={handleChange}
        />
        {errors.password && <span className="error">{errors.password[0]}</span>}

        <select name="role" onChange={handleChange}>
          <option value="touriste">Touriste</option>
          <option value="guide">Guide</option>
          <option value="admin">Admin</option>
        </select>

        <button disabled={loading}>
          {loading ? "Création..." : "S'inscrire"}
        </button>

        <p>
          Déjà un compte ? <Link to="/">Se connecter</Link>
        </p>

      </form>
    </div>
  );
}

export default Register;