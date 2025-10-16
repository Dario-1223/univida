<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Univida - Acompañamiento y Prevención</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background: linear-gradient(135deg, #0066ff 0%, #00ccff 50%, #0066ff 100%);
      background-size: 200% 200%;
      animation: gradientMove 10s ease infinite;
      color: #333;
    }

    @keyframes gradientMove {
      0%, 100% {
        background-position: 0% 50%;
      }
      50% {
        background-position: 100% 50%;
      }
    }

    /* ----- Header ----- */
    header {
      background: #004aad;
      color: white;
      padding: 12px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .Logo {
      display: flex;
      align-items: center;
    }

    .Logo a {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: white;
    }

    .Logo img {
      height: 36px;
      margin-right: 10px;
      background: none;
      border-radius: 0;
      padding: 0;
    }

    .Logo-text {
      font-size: 18px;
      font-weight: bold;
    }

    .nav-links a {
      text-decoration: none;
    }

    .login-button {
      background: #ffca28;
      color: #004aad;
      border: none;
      padding: 8px 18px;
      font-size: 0.9rem;
      border-radius: 20px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }

    .login-button:hover {
      background: #ffc107;
    }

    /* ----- Hero Section con Carrusel ----- */
    .hero-section {
      position: relative;
      height: 60vh;
      min-height: 450px;
      max-height: 550px;
      overflow: hidden;
    }

    .carousel {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.9);
    }

    .carousel img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      object-position: center center;
      position: absolute;
      top: 0;
      left: 0;
      opacity: 0;
      transition: opacity 1s ease-in-out;
      background: white;
    }

    .carousel img.active {
      opacity: 1;
    }

    .hero-text {
      position: absolute;
      bottom: 50px;
      left: 50px;
      max-width: 500px;
      padding: 25px 30px;
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      border-radius: 14px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.08);
      z-index: 2;
    }

    .hero-text h1 {
      font-size: 1.6rem;
      font-weight: 800;
      color: #004aad;
      margin-bottom: 12px;
      line-height: 1.3;
      text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
    }

    .hero-text p {
      font-size: 1rem;
      color: #d4a800;
      font-weight: 600;
      line-height: 1.5;
      text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.3);
    }

    /* ----- Info Cards ----- */
    .info-cards {
      padding: 60px 10%;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      position: relative;
      z-index: 1;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.5);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }

    .card-icon {
      font-size: 2.2rem;
      margin-bottom: 15px;
      color: #004aad;
    }

    .card h3 {
      margin-bottom: 12px;
      font-size: 1.25rem;
      color: #004aad;
    }

    .card p {
      color: #555;
      line-height: 1.5;
    }

    /* ----- Footer ----- */
    footer {
      background: rgba(0, 74, 173, 0.95);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      color: white;
      text-align: center;
      padding: 16px;
      margin-top: 40px;
    }

    @media (max-width: 768px) {
      .hero-section {
        height: 55vh;
        min-height: 400px;
        max-height: 500px;
      }

      .hero-text {
        bottom: 30px;
        left: 25px;
        right: 25px;
        max-width: none;
        padding: 20px 25px;
      }

      .hero-text h1 {
        font-size: 1.3rem;
      }

      .hero-text p {
        font-size: 0.9rem;
      }

      .info-cards {
        padding: 40px 5%;
      }
    }
  </style>
</head>
<body>
  <!-- Header/Navbar -->
  <header>
    <div class="Logo">
      <a href="{{ route('about') }}">
        <img src="{{ asset('img/Logo.png') }}" alt="Logo Univida">
        <span class="Logo-text">Univida</span>
      </a>
    </div>
    <div class="nav-links">
      <a href="{{ route('rol') }}"><button class="login-button">Iniciar Sesión</button></a>
    </div>
  </header>

  <!-- Sección con carrusel -->
  <section class="hero-section">
    <div class="carousel">
      <img src="{{ asset('img/imagen1.png') }}" class="active" alt="Fondo 1">
      <img src="{{ asset('img/imagen2.png') }}" alt="Fondo 2">
      <img src="{{ asset('img/imagen3.png') }}" alt="Fondo 3">
    </div>

    <div class="hero-text">
      <h1>Univida: Acompañamiento y prevención de violencia en la comunidad universitaria</h1>
      <p>Estamos aquí para escucharte, apoyarte y darte las herramientas que necesitas.</p>
    </div>
  </section>

  <!-- Info Cards -->
  <section class="info-cards">
    <div class="card">
      <a href="{{ route('about') }}" style="text-decoration: none; color: inherit; display: block; height: 100%;">
        <div class="card-icon">❓</div>
        <h3>¿Qué es Univida?</h3>
        <p>Conoce la misión y visión de nuestro proyecto.</p>
      </a>
    </div>
    <div class="card">
      <a href="{{ route('services') }}" style="text-decoration: none; color: inherit; display: block; height: 100%;">
        <div class="card-icon">🤝</div>
        <h3>Cómo te podemos ayudar</h3>
        <p>Descubre nuestros servicios de apoyo y prevención.</p>
      </a>
    </div>
    <div class="card">
      <a href="{{ route('resources') }}" style="text-decoration: none; color: inherit; display: block; height: 100%;">
        <div class="card-icon">📚</div>
        <h3>Recursos disponibles</h3>
        <p>Accede a protocolos, guías y contactos de emergencia.</p>
      </a>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Univida. Todos los derechos reservados.</p>
  </footer>

  <!-- Script del carrusel -->
  <script>
    let index = 0;
    const images = document.querySelectorAll(".carousel img");

    function startCarousel() {
      setInterval(() => {
        images[index].classList.remove("active");
        index = (index + 1) % images.length;
        images[index].classList.add("active");
      }, 5000);
    }

    window.addEventListener('DOMContentLoaded', startCarousel);
  </script>
</body>
</html>