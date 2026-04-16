import { useEffect, useState } from "react";
import API from "./services/api";
import "./style/touriste.css";

function TouristePage() {
  const [guides, setGuides] = useState([]);
  const [selectedGuide, setSelectedGuide] = useState(null);
  const [showReservation, setShowReservation] = useState(false);

  const [reservation, setReservation] = useState({
    date_reservations: "",
    heure_reservations: "",
    ville: "",
    guides_id: "",
    touristes_id: 1, // ⚠️ remplacer par user connecté
  });

  // charger guides
  useEffect(() => {
    API.get("/guides")
      .then(res => setGuides(res.data))
      .catch(err => console.log(err));
  }, []);

  // handle change form
  const handleChange = (e) => {
    setReservation({
      ...reservation,
      [e.target.name]: e.target.value,
    });
  };

  // envoyer réservation
  const handleReservation = async (e) => {
    e.preventDefault();

    try {
      await API.post("/reservations", reservation);
      alert("Réservation envoyée !");
      setShowReservation(false);
    } catch (err) {
      console.log(err);
    }
  };

  return (
    <div className="touriste-container">

      {/* HERO */}
      <div className="hero">
        <h1>Guide-Fès 🌍</h1>
        <p>Réservez facilement un guide et explorez la ville.</p>
        <button onClick={() => setShowReservation(true)}>
          Réserver facilement
        </button>
      </div>

      {/* GUIDES */}
      <h2>Nos Guides</h2>

      <div className="guides">
        {guides.map((g) => (
          <div className="guide-card" key={g.id}>
            <h3>{g.nom} {g.prenom}</h3>
            <p>{g.ville}</p>

            <button onClick={() => {
              setSelectedGuide(g);
            }}>
              Afficher plus
            </button>

            <button onClick={() => {
              setReservation({...reservation, guides_id: g.id});
              setShowReservation(true);
            }}>
              Réserver
            </button>
          </div>
        ))}
      </div>

      {/* MODAL DETAILS */}
      {selectedGuide && (
        <div className="modal">
          <div className="modal-content">
            <h2>Détails Guide</h2>

            <p><b>Nom :</b> {selectedGuide.nom}</p>
            <p><b>Prénom :</b> {selectedGuide.prenom}</p>
            <p><b>Diplôme :</b> {selectedGuide.deplome}</p>
            <p><b>Étude :</b> {selectedGuide.etude}</p>
            <p><b>Téléphone :</b> {selectedGuide.telephone}</p>
            <p><b>Ville :</b> {selectedGuide.ville}</p>

            <button onClick={() => setSelectedGuide(null)}>Fermer</button>
          </div>
        </div>
      )}

      {/* MODAL RESERVATION */}
      {showReservation && (
        <div className="modal">
          <div className="modal-content">
            <h2>Réservation</h2>

            <form onSubmit={handleReservation}>

              <input
                type="date"
                name="date_reservations"
                onChange={handleChange}
              />

              <input
                type="time"
                name="heure_reservations"
                onChange={handleChange}
              />

              <input
                type="text"
                name="ville"
                placeholder="Ville"
                onChange={handleChange}
              />

              {/* SELECT GUIDES */}
              <select name="guides_id" onChange={handleChange}>
                <option>Choisir un guide</option>
                {guides.map(g => (
                  <option key={g.id} value={g.id}>
                    {g.nom} {g.prenom}
                  </option>
                ))}
              </select>

              <button type="submit">Confirmer</button>
            </form>

            <button onClick={() => setShowReservation(false)}>
              Fermer
            </button>

          </div>
        </div>
      )}

    </div>
  );
}

export default TouristePage;