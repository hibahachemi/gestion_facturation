import { useEffect } from "react";
import { useNavigate } from "react-router-dom";
import API from "./services/api";

function Logout() {
  const navigate = useNavigate();

  useEffect(() => {
    const logoutUser = async () => {
      try {
        await API.post("/logout"); // optionnel selon backend
      } catch (err) {
        console.log(err);
      } finally {
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        localStorage.removeItem("role");

        navigate("/");
      }
    };

    logoutUser();
  }, [navigate]);

  return <p>Déconnexion en cours...</p>;
}

export default Logout;