<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perpustakaan Digital</title>
  <meta name="description" content="Pinjam buku digital dengan mudah dan cepat">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg, #FFF8DC, #FEF3C7);
  font-family: 'Poppins', sans-serif;
}

.hero {
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  min-height: 100vh;
  padding: 40px;
  position: relative;
}

/* 🔥 background shape biar gak polos */
.hero::before {
  content: "";
  position: absolute;
  right: -100px;
  top: -100px;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, #FACC15, transparent 70%);
  opacity: 0.3;
  z-index: 0;
}

/* TEXT */
.hero-text {
  z-index: 2;
}

.hero-text h1 {
  font-size: 44px;
  font-weight: 700;
}

.hero-text p {
  margin: 20px 0;
  color: #4b5563;
}

/* BUTTON */
.buttons {
  display: flex;
  gap: 12px;
}

.btn-primary {
  background: #FACC15;
  padding: 12px 26px;
  border-radius: 999px;
  font-weight: bold;
  text-decoration: none;
  color: black;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.btn-secondary {
  border: 2px solid #FACC15;
  padding: 12px 26px;
  border-radius: 999px;
  text-decoration: none;
  color: black;
}

/* 🔥 GAMBAR AREA */
.hero-image {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* glow belakang gambar */
.hero-image::before {
  content: "";
  position: absolute;
  width: 350px;
  height: 350px;
  background: #FACC15;
  filter: blur(120px);
  z-index: 0;
  opacity: 0.4;
}

/* gambar besar */
.book {
  width: 230px;
  height: 320px;
  border-radius: 20px;
  object-fit: cover;
  box-shadow: 0 25px 40px rgba(0,0,0,0.2);
  position: relative;
  z-index: 2;
  transition: 0.3s;
}

/* posisi biar dramatis */
.book:nth-child(1) {
  transform: rotate(-10deg) translateX(-40px);
  position: absolute;
}

.book:nth-child(2) {
  transform: rotate(10deg) translateX(40px);
}

/* hover */
.book:hover {
  transform: scale(1.05);
}

/* responsive */
@media(max-width: 768px){
  .hero {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .hero-image {
    margin-top: 40px;
  }
}
</style>

</head>
<body>

  <div class="container">
    <section class="hero">

  <div class="hero-text">
    <h1>
      Baca Lebih Mudah, <br> Pinjam Lebih Cepat
    </h1>

    <p>
      Akses koleksi buku digital dengan mudah dan cepat. 
      Daftarkan dirimu sekarang dan mulai membaca tanpa batas.
    </p>

    <div class="buttons">
      <a href="register" class="btn-primary">Mendaftar</a>
      <a href="login" class="btn-secondary">Login</a>
    </div>
  </div>

  <div class="hero-image">
    <img src="{{ asset('img/koleksi1.jpg') }}" class="book">
    <img src="{{ asset('img/koleksi2.jpg') }}" class="book">
  </div>

</section>
  </div>

</body>
</html>