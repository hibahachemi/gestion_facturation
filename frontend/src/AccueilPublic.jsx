import React from "react";
import "./Style/AccueilPublic.css";

export default function AccueilPublic() {
    return (
        <div className="container">

            {/* Header */}
            <header className="header">
                <div className="left">
                    <img src="/guidelogo.jpeg" alt="logo" className="logo" />
                    <h1 className="title">Guide-Fès</h1>
                </div>

                <div className="buttons">
                    <a href="/login" className="btn">Connexion</a>
                    <a href="/register" className="btn-outline">Créer un compte</a>
                </div>
            </header>

            {/* Hero Video */}
            <section className="hero">
                <video className="video" autoPlay muted loop>
                    <source src="/voo.mp4" type="video/mp4" />
                </video>

                <div className="overlay">

                </div>
            </section>

            {/* Description */}
            <section className="section">
                <h2><i>Bienvenue à Fès</i></h2>
                <p><em>

                    Fès est la plus ancienne et la plus grande ville médiévale encore habitée dans le monde, 
                    un véritable joyau du patrimoine marocain. Elle séduit par ses ruelles labyrinthiques, 
                    ses médersas historiques et ses souks animés, où l'artisanat traditionnel prospère depuis des siècles.
                     La ville abrite des monuments emblématiques tels que la médersa Bou Inania, la mosquée Al Quaraouiyine et la porte Bab Boujloud, qui reflètent l'architecture islamique et l'histoire riche de la région. La découverte de Fès comprend également un voyage dans le temps à travers ses quartiers anciens, où les artisans continuent de pratiquer des métiers traditionnels comme la poterie, la maroquinerie et la tannerie, offrant aux visiteurs un aperçu vivant de la culture médiévale marocaine.
                    Visiter Fès, c'est plonger dans une atmosphère authentique, entre traditions millénaires et vie quotidienne contemporaine, tout en explorant un héritage architectural unique qui fait la renommée de la ville au monde entier.
                </em>
                </p>
                <a href="#decouvrir" className="btn">Connexion</a>
            </section>
            <section className="villes-section">
                <h2 className="section-title">🎯<i>Nos destinations marocaines à Fès</i> </h2>

                <div className="villes-grid">

                    <div className="ville-card">
                        <img src="/img1.png" alt="" />
                        <h3>Médina de Fès</h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">123</span>

                            <span className="tourist-count">
                                👤 2,450 anciens touristes
                            </span>
                        </div>
                    </div>

                    <div className="ville-card">
                        <img src="/img3bouj.png" alt="" />
                        <h3>Bab Boujloud</h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">98</span>

                            <span className="tourist-count">
                                👤 1,800 anciens touristes
                            </span>
                        </div>
                    </div>

                    <div className="ville-card">
                        <img src="/assets/images/fes3.jpg" alt="" />
                        <h3>Tanneries</h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">150</span>

                            <span className="tourist-count">
                                👤 2,100 anciens touristes
                            </span>
                        </div>
                    </div>

                    <div className="ville-card">
                        <img src="/assets/images/fes4.jpg" alt="" />
                        <h3>Al Quaraouiyine</h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">200</span>

                            <span className="tourist-count">
                                👤 3,000 anciens touristes
                            </span>
                        </div>
                    </div>

                    <div className="ville-card">
                        <img src="/img2.jpg" alt="" />
                        <h3>Jnan Sbil</h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">75</span>

                            <span className="tourist-count">
                                👤 1,200 anciens touristes
                            </span>
                        </div>
                    </div>

                    <div className="ville-card">
                        <img src="/img4.png" alt="" />
                        <h3>Palais Royal</h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">180</span>

                            <span className="tourist-count">
                                👤 2,600 anciens touristes
                            </span>
                        </div>
                    </div>

                    <div className="ville-card">
                        <img src="/" alt="" />
                        <h3></h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">230</span>

                            <span className="tourist-count">
                                👤 1,400 anciens touristes
                            </span>
                        </div>
                    </div>

                    <div className="ville-card">
                        <img src="/" alt="" />
                        <h3></h3>

                        <div className="interaction">
                            <span className="like-btn">❤️</span>
                            <span className="like-count">1k</span>

                            <span className="tourist-count">
                                👤 2,730 anciens touristes
                            </span>
                        </div>
                    </div>

                    {/* زيدي حتى 8 cards بنفس الطريقة */}

                </div>
            </section>

            <section className="hero">
                <video className="video" autoPlay muted loop>
                    <source src="/voo.mp4" type="video/mp4" />
                </video>

                <div className="overlay">

                </div>
            </section>






            {/* Footer */}
            <footer className="footer">
                <div className="footer-content">
                    <div>
                        <h2>Guide-Fès</h2>
                        
                          <h5>PO Box : +761-069-672</h5>
                        <h5>Location : Hay Essaada, Marrakech, morocco</h5>
                        
                    
                    </div>

                    <div className="links">
                        <a href="/">Accueil</a>
                        <a href="/guides">Guides</a>
                        <a href="/reservation">Réservation</a>
                        <a href="/contact">Contact</a>
                    </div>

                    <div className="social">
                        <p>Suivez-nous :</p>
                        <div className="icons">
                            <span>🌐</span>
                            <span>📸</span>
                            <span>🐦</span>
                        </div>
                    </div>
                </div>

                <p className="copyright">
                    © 2026 Guide-Fès - Tous droits réservés
                </p>
            </footer>

        </div>
    );
}