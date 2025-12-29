<?php

@include 'database.php';

session_start();

if(!isset($_SESSION['user_name'])){
   header('location: loginform.php');
   exit;
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Location de Voitures - BlueRent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">BlueRent</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="menu" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link nav-custom" href="#home">Accueil</a></li>
        <li class="nav-item"><a class="nav-link nav-custom" href="index_voitures.html">Voitures</a></li>
        <li class="nav-item"><a class="nav-link nav-custom" href="#destinations">Destinations</a></li>
        <li class="nav-item"><a class="nav-link nav-custom" href="#voitures">Offres</a></li>
        <li class="nav-item"><a class="nav-link nav-custom" href="#contact">Contact</a></li>
         <li class="nav-item"><a class="nav-link nav-custom" href="#avis">Avis</a></li>
 <a href="logout.php" class="login-btn text-danger">
  <i class="fas fa-sign-out-alt"></i>
  <span class="login-text">Log Out</span>
</a>
      </ul>
    </div>
  </div>
</nav>

<header id="home" class="hero">
  <div class="container text-center text-white">
    <h1 class="display-3 fw-bold mb-4">Louez la liberté</h1>
    <p class="lead mb-5">Large gamme de véhicules pour tous vos besoins au Maroc.</p>
    
    <div class="booking-bar p-4 rounded shadow-lg mx-auto">
     <form action="search.php" method="GET" class="row g-3 align-items-end text-white">
        <div class="col-md-3 text-start">
          <label class="form-label fw-bold">Prise en charge</label>
<select class="form-select city-list" name="pickup" required></select>
        </div>
        <div class="col-md-3 text-start">
          <label class="form-label fw-bold">Restitution</label>
  <select class="form-select city-list" name="dropoff" required></select>
        </div>
       <div class="col-md-2 text-start">
  <label class="form-label fw-bold">Début</label>
<input type="date" id="dateDebut" name="start_date" class="form-control" required>
</div>
<div class="col-md-2 text-start">
  <label class="form-label fw-bold">Fin</label>
<input type="date" id="dateFin" name="end_date" class="form-control" required>
</div>
<script>
  const inputDebut = document.getElementById('dateDebut');
  const inputFin = document.getElementById('dateFin');

  // --- ÉTAPE 1 : Bloquer les jours passés pour la date de début ---
  // On récupère la date d'aujourd'hui au format YYYY-MM-DD
  const today = new Date().toISOString().split('T')[0];
  inputDebut.setAttribute('min', today);

  // --- ÉTAPE 2 : Synchroniser la date de fin ---
  inputDebut.addEventListener('change', function() {
    const dateChoisie = inputDebut.value;
    
    if (dateChoisie) {
      // La date de fin ne peut pas être avant la date de début
      inputFin.setAttribute('min', dateChoisie);
      
      // Si l'utilisateur avait déjà choisi une date de fin qui devient invalide
      if (inputFin.value && inputFin.value < dateChoisie) {
        inputFin.value = dateChoisie; // On remet la date de fin égale au début
      }
    }
  });
</script>
        <div class="col-md-2">
<button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
  Chercher
</button>
        </div>
      </form>
    </div>
  </div>
</header>

<section id="stats" class="py-5 bg-light text-center">
  <div class="container">
    <div class="row">
      <div class="col-md-3"><h2 class="counter text-primary" data-target="+900">0</h2><p>Clients</p></div>
      <div class="col-md-3"><h2 class="counter text-primary" data-target="+20">0</h2><p>Voitures</p></div>
      <div class="col-md-3"><h2 class="counter text-primary" data-target="3">0</h2><p>Années d'expérience</p></div>
      <div class="col-md-3"><h2 class="counter text-primary" data-target="24">0</h2><p>Support 24/7</p></div>
    </div>
  </div>
</section>

<section class="py-5 text-center bg-white">
  <div class="container">
    <h2 class="mb-5">Pourquoi nous choisir ?</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="feature-card icon-blue">
          <i class="fas fa-car mb-3"></i>
          <h5>Voitures moderne</h5>
          <p>Véhicules récents et entretenus.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card icon-green">
          <i class="fas fa-euro-sign mb-3"></i>
          <h5>Meilleur prix</h5>
          <p>Tarifs compétitifs toute l'année.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card icon-yellow">
          <i class="fas fa-shield-alt mb-3"></i>
          <h5>Assurance</h5>
          <p>Roulez en toute <br> sérénité.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card icon-red">
          <i class="fas fa-headset mb-3"></i>
          <h5>Support 24/7</h5>
          <p>Une assistance à votre écoute.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="destinations" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Destinations Populaires</h2>
    <div class="swiper mySwiper">
      <div class="swiper-wrapper" id="slider-villes"></div>
    </div>
  </div>
</section>

<section class="py-5 bg-white text-center">
  <div class="container">
    <h2 class="mb-5">Types de voitures</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-card icon-blue">
          <i class="fas fa-car-side mb-3"></i>
          <h5>Économique</h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card icon-red">
          <i class="fas fa-bolt mb-3"></i>
          <h5>Sportive</h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-card icon-green">
          <i class="fas fa-suitcase mb-3"></i>
          <h5>Business</h5>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="voitures" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Nos Offres</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card car-card border-0 shadow-sm position-relative">
          <span class="badge-promo bg-danger">-5%</span>
          <img src="https://cdn.dealerk.fr/dealer/datafiles/vehicle/images/$original$/402/s6UWfCwsSTUmEtFm.png" class="card-img-top">
          <div class="card-body">
            <h5>Dacia Sandero</h5>
            <p>À partir de 200 DH / jour</p>
            <button onclick="location.href='lister.php'" class="btn btn-outline-primary w-100 btn-anim">Réserver</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card car-card border-0 shadow-sm position-relative">
          <span class="badge-promo bg-success">Nouveau</span>
          <img src="https://cdn-datak.motork.net/configurator-icon/cars/fr/800/VOLKSWAGEN/TIGUAN/43118_SUV-5-DOORS/volkswagen-tiguan-side-view.png" class="card-img-top">
          <div class="card-body">
            <h5>VW Tiguan</h5>
            <p>À partir de 700 DH / jour</p>
            <button onclick="location.href='lister.php'" class="btn btn-outline-primary w-100 btn-anim">Réserver</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card car-card border-0 shadow-sm position-relative">
          <span class="badge-promo bg-warning text-dark">-7%</span>
          <img src="https://cdn.mauto.ma/newmauto/images/images-cars/cupra-formentor.png" class="card-img-top">
          <div class="card-body">
            <h5>Cupra Formentor</h5>
            <p>À partir de 1100 DH / jour</p>
            <button onclick="location.href='lister.php'" class="btn btn-outline-primary w-100 btn-anim">Réserver</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="avis" class="py-5 bg-light text-center">
    <div class="container">
        <h2 class="mb-5">Avis Clients</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card avis-card border-0 shadow-sm p-4">
              <i class="fas fa-quote-left text-primary mb-3 fa-2x"></i>
              <h5>Ahmed R.</h5>
              <p class="text-warning mb-2">⭐⭐⭐⭐⭐</p>
              <p class="fst-italic">"Excellent service, voiture propre et personnel très accueillant. Je recommande !"</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card avis-card border-0 shadow-sm p-4">
              <i class="fas fa-quote-left text-primary mb-3 fa-2x"></i>
              <h5>Sofia L.</h5>
              <p class="text-warning mb-2">⭐⭐⭐⭐⭐</p>
              <p class="fst-italic">"Réservation facile et rapide. La voiture était en parfait état pour mon voyage."</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card avis-card border-0 shadow-sm p-4">
              <i class="fas fa-quote-left text-primary mb-3 fa-2x"></i>
              <h5>Youssef M.</h5>
              <p class="text-warning mb-2">⭐⭐⭐⭐</p>
              <p class="fst-italic">"Très bon rapport qualité/prix. Un peu d'attente à l'agence mais service pro."</p>
            </div>
          </div>
        </div>
    </div>
</section>

<section id="contact" class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-5">Contact</h2>
    <form action="insertavis.php" method="POST" class="mx-auto w-50">
      <input type="text" name="Nom" class="form-control mb-3" placeholder="Nom">
      <input type="email" name="Email" class="form-control mb-3" placeholder="Email">
      <textarea name="Message" class="form-control mb-3" placeholder="Message"></textarea>
      <button class="btn btn-dark w-100 btn-anim">Envoyer</button>
    </form>
  </div>
</section>

<footer class="lux-footer">
  <div class="container">
    <div class="row g-4">

      <div class="col-lg-3">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="lux-badge"><i class="fa-solid fa-car"></i></div>
          <h4 class="lux-title mb-0">BlueRent</h4>
        </div>
        <p class="lux-muted">
          Votre partenaire de confiance pour la location
          de véhicules premium.
        </p>
        <div class="d-flex gap-2 lux-social">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-x-twitter"></i></a>
        </div>
      </div>

      <div class="col-lg-3">
        <h6 class="lux-section-title">Liens Rapides</h6>
        <a class="lux-link d-block" href="index.html">Accueil</a>
        <a class="lux-link d-block" href="index_voitures.html">Voitures</a>
        <a class="lux-link d-block" href="#contact">Contact</a>
        
      </div>

      <div class="col-lg-3">
        <h6 class="lux-section-title">Contact</h6>
        <div class="lux-contact-line">
          <i class="fas fa-map-marker-alt"></i>
          Tanger, Riad Tetouan
        </div>
        <div class="lux-contact-line">
          <i class="fas fa-phone"></i>
          +212 605-3319
        </div>
        <div class="lux-contact-line">
          <i class="fas fa-envelope"></i>
          bluerent@gmail.ma
        </div>
      </div>

      <div class="col-lg-3">
        <h6 class="lux-section-title">Horaires</h6>
        <table class="lux-hours w-100">
          <tr><td>Lundi – Vendredi</td><td>09:00 – 19:00</td></tr>
          <tr><td>Samedi</td><td>10:00 – 14:00</td></tr>
          <tr><td>Dimanche</td><td>Fermé</td></tr>
        </table>
      </div>

    </div>

    <div class="text-center mt-4 opacity-75">
      © 2025 BlueRent — Tous droits réservés
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
  // LES 11 VILLES AVEC DESCRIPTIONS MISES À JOUR
const villes = [
    { n: "Larache", d: "ville portuaire historique au nord du Maroc.", u: "https://upload.wikimedia.org/wikipedia/commons/thumb/9/9d/Larache_de_nuit_%2814161711729%29.jpg/1100px-Larache_de_nuit_%2814161711729%29.jpg" },
    { n: "Tanger", d: "La porte du détroit, entre mer et océan.", u: "https://media.licdn.com/dms/image/sync/v2/C4E27AQGgVMXcyjCwug/articleshare-shrink_800/articleshare-shrink_800/0/1711695144100?e=2147483647&v=beta&t=oqX9Z70KG8a5yt08O1BOFrXn2LVAo73w4l72lOYT8JM" },
    { n: "Rabat", d: "Capitale moderne chargée d'histoire.", u: "https://www.challenge.ma/wp-content/uploads/2024/10/800x400_rabat_trt_flash_1.jpg" },
    { n: "Casablanca", d: "Métropole dynamique et centre économique.", u: "https://i0.wp.com/www.specialmorocco.com/wp-content/uploads/2024/12/Casablanca-morocco-tour-01.webp?fit=800%2C400&ssl=1" },
    { n: "Agadir", d: "Soleil toute l'année et plages magnifiques.", u: "https://www.swedavia.com/globalassets/destinationer/agadir/doandseeattractions/bilder/134409/" },
    { n: "Dakhla", d: "Paradis du kitesurf entre lagon et désert.", u: "https://www.peritrekevent.com/public/img/big/shutterstock1181954800800x400jpg_66d61c8e82ad54.16448961.jpg" },
    { n: "Merzouga", d: "Dunes dorées et nuits étoilées au Sahara.", u: "https://cdn.surfingtheplanet.com/wp-content/uploads/2017/05/dromedarios-desierto-merzouga-marruecos-800x400.jpg" },
    { n: "Chefchaouen", d: "La célèbre ville bleue nichée dans le Rif.", u: "https://i0.wp.com/www.specialmorocco.com/wp-content/uploads/2024/12/chefchaouen-morocco-tour01.webp?fit=800%2C400&ssl=1" },
    { n: "Tetouan", d: "Héritage andalou et charme méditerranéen.", u: "https://exploretetouan.com/wp-content/uploads/2025/06/002.webp" },
    { n: "Al Hoceima", d: "La perle de la Méditerranée et ses criques.", u: "https://static.yabiladi.com/files/articles/a3f21ee1f1ee573ca2f3facdc962ec46.jpg" },
    { n: "Ouarzazat", d: "Porte du désert et studios de cinéma mondiaux.", u: "https://souss.ma/uploads/images/tours/slider/318363_kl2NQVY.jpg" },
    { n: "Martil", d: "ville côtière animée près de Tétouan.", u: "https://aujourdhui.ma/wp-content/uploads/2025/10/Martil.jpg?x44726" },
];

// REMPLISSAGE DES SELECTS ET DU SLIDER
const citySelects = document.querySelectorAll('.city-list');
const sliderVilles = document.getElementById('slider-villes');

villes.forEach(v => {
    citySelects.forEach(s => s.innerHTML += `<option>${v.n}</option>`);
    sliderVilles.innerHTML += `
        <div class="swiper-slide">
            <img src="${v.u}">
            <div class="slide-name">${v.n}</div>
            <div class="slide-info">
                <h5>${v.n}</h5>
                <p>${v.d}</p>
            </div>
        </div>`;
});

// INITIALISATION SWIPER INFINI
new Swiper(".mySwiper", {
    slidesPerView: "auto",
    spaceBetween: 25,
    loop: true,
    speed: 5000,
    autoplay: { delay: 0, disableOnInteraction: false },
    freeMode: true,
});

// COMPTEURS STATISTIQUES (SUPPORT DU +)
document.querySelectorAll('.counter').forEach(counter => {
    const update = () => {
        const targetStr = counter.dataset.target;
        const hasPlus = targetStr.includes('+');
        const target = parseInt(targetStr.replace('+', ''));
        const count = parseInt(counter.innerText);
        const inc = target / 150;

        if(count < target){
            counter.innerText = Math.ceil(count + inc);
            setTimeout(update, 25);
        } else {
            counter.innerText = (hasPlus ? '+' : '') + target;
        }
    }
    update();
});
const catalogue = [
    { nom: "Dacia Sandero", prix: 250, img: "https://cdn.dealerk.fr/dealer/datafiles/vehicle/images/$original$/402/s6UWfCwsSTUmEtFm.png", cat: "Économique", trans: "Manuelle" },
    { nom: "Volkswagen Tiguan", prix: 750, img: "https://cdn-datak.motork.net/configurator-icon/cars/fr/800/VOLKSWAGEN/TIGUAN/43118_SUV-5-DOORS/volkswagen-tiguan-side-view.png", cat: "SUV", trans: "Auto" },
    { nom: "Cupra Formentor", prix: 1100, img: "https://cdn.mauto.ma/newmauto/images/images-cars/cupra-formentor.png", cat: "Sport", trans: "Auto" },
    { nom: "Renault Clio 5", prix: 350, img: "https://www.renault.ma/CountriesData/Morocco/images/cars/clio/clio5-ph2/clio-v-ph2-side-view.png", cat: "Économique", trans: "Manuelle" },
    { nom: "Range Rover Velar", prix: 1800, img: "https://www.landrover.fr/content/dam/landrover/market/master/vdp/velar-l560-24my/jlr-vdp-l560-24my-side-view.png", cat: "Luxe", trans: "Auto" },
    { nom: "Hyundai Tucson", prix: 650, img: "https://www.hyundai.ma/wp-content/uploads/2021/05/tucson-side.png", cat: "SUV", trans: "Auto" }
];

const container = document.getElementById('catalogue-voitures');

catalogue.forEach(car => {
    container.innerHTML += `
        <div class="col-md-4">
            <div class="card car-card border-0 shadow-sm h-100">
                <div class="p-3">
                    <img src="${car.img}" class="card-img-top img-fluid" style="height: 180px; object-fit: contain;">
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-primary-subtle text-primary">${car.cat}</span>
                        <span class="text-muted small"><i class="fas fa-cog"></i> ${car.trans}</span>
                    </div>
                    <h5 class="card-title fw-bold">${car.nom}</h5>
                    <p class="text-primary fw-bold fs-5 mb-3">${car.prix} DH <span class="text-muted small fw-normal">/ jour</span></p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary w-100 fw-bold">Détails</button>
                        <button class="btn btn-primary w-100 fw-bold">Louer</button>
                    </div>
                </div>
            </div>
        </div>
    `;
});
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registerForm');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const errorMsg = document.getElementById('passwordError');

    form.addEventListener('submit', (event) => {
        let isValid = true;

        // Vérification des mots de passe
        if (password.value !== confirmPassword.value) {
            errorMsg.classList.remove('d-none');
            confirmPassword.classList.add('is-invalid');
            isValid = false;
        } else {
            errorMsg.classList.add('d-none');
            confirmPassword.classList.remove('is-invalid');
            confirmPassword.classList.add('is-valid');
        }

        // Validation Bootstrap
        if (!form.checkValidity() || !isValid) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });
});
// Fonction pour basculer entre Login et Register
function toggleAuth() {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (loginForm.classList.contains('d-none')) {
        loginForm.classList.remove('d-none');
        registerForm.classList.add('d-none');
    } else {
        loginForm.classList.add('d-none');
        registerForm.classList.remove('d-none');
    }
}
document.getElementById('formRegister').addEventListener('submit', function(e) {
    const p1 = document.getElementById('pass').value;
    const p2 = document.getElementById('confirmPass').value;
    const errorMsg = document.getElementById('msgError');

    if (p1 !== p2) {
        e.preventDefault(); // Bloque l'envoi du formulaire
        errorMsg.classList.remove('d-none'); // Affiche le texte rouge
        document.getElementById('confirmPass').classList.add('is-invalid');
    }
});
</script>
<style>
  /* TES VARIABLES ORIGINALES */
:root {
    --primary: #007bff;
    --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

/* SUPPRIMER LA SURFACE BLANCHE SOUS LA NAVIGATION */
body {
    margin-top: 0;
    font-family: 'Segoe UI', sans-serif;
    scroll-behavior: smooth;
}

/* NAVBAR : EFFET DE SURVOL SUR LES LIENS */
.nav-custom { position: relative; transition: var(--transition); }
.nav-custom::after {
    content: ''; position: absolute; bottom: 0; left: 0; width: 0;
    height: 2px; background: var(--primary); transition: var(--transition);
}
.nav-custom:hover::after { width: 100%; }
.nav-custom:hover { transform: scale(1.1); color: var(--primary) !important; }

/* HERO ET BACKGROUND FLOU */
.hero {
    height: 100vh;
    padding-top: 80px;
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                url("https://images.unsplash.com/photo-1503376780353-7e6692767b70") center/cover no-repeat;
    display: flex; align-items: center;
}

.booking-bar { 
    max-width: 1000px; 
    border-radius: 15px; 
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* ANIMATION SURVOL VOITURES */
.car-card {
    transition: var(--transition);
    cursor: pointer;
    overflow: hidden;
}

.car-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
}

.car-card img {
    transition: var(--transition);
}

.car-card:hover img {
    transform: scale(1.08);
}

/* ANIMATION BOUTONS */
.btn-anim {
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.btn-anim:hover {
    transform: scale(1.05);
    letter-spacing: 1px;
    box-shadow: 0 5px 15px rgba(0,123,255,0.4);
}

/* FOOTER : LARGEUR DIMINUÉE */
.footer-container {
    max-width: 300px;
    font-size: 0.9rem;
    opacity: 0.8;
}

/* ICONES : EFFET DE COULEUR DE FOND DYNAMIQUE */
.feature-card {
    padding: 30px; border-radius: 15px; transition: var(--transition);
    background: #fff; border: 1px solid #eee;
}
.feature-card i { font-size: 3rem; transition: var(--transition); }

.icon-blue i { color: #007bff; }
.icon-blue:hover { background: #007bff; color: #fff; }

.icon-green i { color: #28a745; }
.icon-green:hover { background: #28a745; color: #fff; }

.icon-yellow i { color: #ffc107; }
.icon-yellow:hover { background: #ffc107; color: #fff; }

.icon-red i { color: #dc3545; }
.icon-red:hover { background: #dc3545; color: #fff; }

.feature-card:hover i { color: #fff !important; transform: rotate(15deg) scale(1.2); }

/* BADGES PROMO */
.badge-promo {
    position: absolute; top: 10px; left: 10px; padding: 5px 12px;
    border-radius: 5px; font-weight: bold; color: white; z-index: 5;
}

/* SLIDER */
.swiper-slide {
    position: relative; overflow: hidden; border-radius: 15px;
    width: 400px; height: 200px;
}
.swiper-slide img { width: 100%; height: 100%; object-fit: cover; transition: var(--transition); }
.slide-name {
    position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);
    color: #fff; font-weight: bold; z-index: 2; text-shadow: 0 2px 10px black; transition: 0.3s;
}
.slide-info {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.7); color: #fff; display: flex;
    flex-direction: column;
    justify-content: center; align-items: center; transform: translateY(100%);
    transition: var(--transition); z-index: 3;
}
.swiper-slide:hover .slide-info { transform: translateY(0); }
.swiper-slide:hover .slide-name { opacity: 0; }

/* STYLE ET ANIMATION DES AVIS */
.avis-card {
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    cursor: pointer;
    background: #ffffff;
    border-radius: 15px;
    height: 100%;
}

.avis-card:hover {
    transform: translateY(-15px) scale(1.03);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.avis-card:hover i {
    transform: scale(1.2) rotate(-10deg);
    transition: transform 0.3s ease;
}
/* BOUTON CONNEXION NAV */
.btn-connexion {
    background-color: #ffffff !important;
    color: #007bff !important;
    border: 2px solid #007bff !important;
    font-weight: bold !important;
    padding: 6px 20px !important;
    border-radius: 8px !important;
    transition: all 0.3s ease !important;
    text-decoration: none;
}

.btn-connexion:hover {
    transform: translateY(-3px) scale(1.05);
    background-color: #007bff !important;
    color: #ffffff !important;
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
}

/* THEME FORMULAIRES (LOGIN/SIGNUP) */
.auth-page {
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url("https://images.unsplash.com/photo-1503376780353-7e6692767b70") center/cover no-repeat;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.auth-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 35px;
    border-radius: 15px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

.phone-group {
    display: flex;
    gap: 10px;
}

.country-code {
    width: 120px !important;
}
/* Ajout spécifique pour la page catalogue */
.bg-primary-subtle {
    background-color: #e7f1ff !important;
}

.mt-n4 {
    margin-top: -4rem !important;
}

.car-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.car-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
}
:root {
    --primary: #007bff;
    --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.auth-page {
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                url("https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1920") center/cover no-repeat;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', sans-serif;
}

.auth-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    border: 1px solid rgba(255,255,255,0.3);
}

.form-control {
    border-radius: 10px;
    padding: 12px;
    border: 1px solid #ddd;
    transition: var(--transition);
}

.form-control:focus {
    box-shadow: 0 0 0 3px rgba(0,123,255,0.2);
    border-color: var(--primary);
}

.input-group-text {
    background: transparent;
    border-right: none;
    color: var(--primary);
    border-radius: 10px 0 0 10px;
}

.input-group .form-control {
    border-left: none;
}

.btn-anim {
    transition: var(--transition);
    border-radius: 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.btn-anim:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,123,255,0.4);
}

/* Effet d'entrée */
.animate-slide {
    animation: slideIn 0.6s ease-out;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
.login-btn {
    display: flex;
    align-items: center;
    text-decoration: none;
    background-color: #2c3e50;
    color: white;
    padding: 4px 4px;
    border-radius: 50px;
    transition: all 0.4s ease-in-out;
    overflow: hidden; /* Cache le texte quand il est à largeur 0 */
}

/* Style de l'icône */
.login-btn i {
    font-size: 22px;
}

/* Texte caché par défaut */
.login-text {
    max-width: 0;
    opacity: 0;
    white-space: nowrap; /* Empêche le texte de sauter à la ligne */
    transition: all 0.4s ease;
    font-weight: bold;
}

/* --- ANIMATION AU SURVOL --- */

.login-btn:hover {
    background-color: #3498db;
    padding-right: 25px; /* Ajoute de l'espace pour le texte qui sort */
}

.login-btn:hover .login-text {
    max-width: 100px; /* Déploie le texte vers la droite */
    opacity: 1;
    margin-left: 12px; /* Espace entre l'icône et le texte */
}

/* Effet de clic */
.login-btn:active {
    transform: scale(0.95);
}
/* Style de base pour le lien */
.link-underlined {
    position: relative;
    display: inline-block;
    padding-bottom: 2px;
}

/* Création de la ligne invisible au repos */
.link-underlined::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0; /* Largeur de départ */
    height: 2px; /* Épaisseur du trait */
    background-color: #0d6efd; /* Couleur du trait (Bleu Bootstrap primary) */
    transition: width 0.3s ease-in-out; /* Animation fluide */
}

/* Animation au survol : la ligne prend toute la largeur */
.link-underlined:hover::after {
    width: 100%;
}

/* Optionnel : Changement de couleur du texte au survol */
.link-underlined:hover {
    color: #0a58ca !important; /* Un bleu légèrement plus foncé */
}

  .lux-footer{
    background: radial-gradient(1200px 500px at 20% 0%, rgba(20,35,70,.6), rgba(8,12,25,1) 55%);
    color:#e8edf7;
    padding:56px 0 18px;
  }
  .lux-title{font-weight:800}
  .lux-muted{color:rgba(232,237,247,.75);line-height:1.7}
  .lux-section-title{font-weight:700;margin-bottom:18px}
  .lux-link{color:rgba(232,237,247,.75);text-decoration:none}
  .lux-link:hover{color:#fff;text-decoration:underline}
  .lux-badge{
    width:44px;height:44px;border-radius:12px;
    background:#f5b400;display:flex;align-items:center;justify-content:center
  }
  .lux-badge i{color:#0b1020}
  .lux-social a{
    width:44px;height:44px;border-radius:50%;
    background:rgba(255,255,255,.08);
    display:flex;align-items:center;justify-content:center;
    color:#fff;text-decoration:none
  }
  .lux-contact-line{display:flex;gap:12px;margin:12px 0}
  .lux-contact-line i{color:#f5b400}
  .lux-hours td{padding:8px 0}
  .lux-hours td:last-child{text-align:right;font-weight:700}
</style>
</body>
</html>