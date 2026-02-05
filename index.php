<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>LUXURY FLORIST</title>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>
/* RESET & GLOBAL */
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Poppins', sans-serif;
}

body{
  background:#fff7fb;
  color:#444;
  scroll-behavior: smooth;
}

/* CONTAINER */
.container{
  width:90%;
  max-width:1100px;
  margin:auto;
}

/* NAVBAR */
header{
  position:fixed;
  top:0;
  width:100%;
  background:#ffffff;
  padding:12px 0;
  box-shadow:0 2px 10px rgba(0,0,0,0.05);
  z-index:999;
}

.navbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.logo{
  font-size:22px;
  font-weight:bold;
  color:#ff7eb3;
}

nav a{
  color:#666;
  text-decoration:none;
  margin-left:20px;
  font-size:14px;
}

nav a:hover{
  color:#ff7eb3;
}

/* HERO */
.hero{
  height:100vh;
  display:flex;
  align-items:center;
  text-align:center;
  position:relative;
  overflow:hidden;
}

.hero-bg{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;
  object-fit:cover;
  z-index:0;
}

/* overlay gradient */
.hero::before{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(135deg, rgba(255,214,232,0.75), rgba(199,233,255,0.75));
  z-index:1;
}

.hero .container{
  position:relative;
  z-index:2;
}

/* Hero Animasi */
.hero h1, .hero p, .hero .btn{
  opacity:0;
  transform: translateY(30px);
  animation-fill-mode: forwards;
}

.hero h1{
  font-size:52px;
  color:#ff7eb3;
  animation: heroText 1s ease-out 0.3s forwards;
}

.hero p{
  font-size:18px;
  margin:15px 0 30px;
  color:#555;
  max-width:600px;
  margin-left:auto;      
  margin-right:auto;
  animation: heroText 1s ease-out 0.6s forwards;
}

.hero .btn{
  padding:12px 35px;
  background:#ff7eb3;
  color:white;
  border-radius:30px;
  text-decoration:none;
  font-weight:bold;
  box-shadow:0 5px 15px rgba(255,126,179,0.4);
  animation: heroText 1s ease-out 0.9s forwards;
}

@keyframes heroText{
  to{
    opacity:1;
    transform: translateY(0);
  }
}

/* SECTION */
section{
  padding:90px 0;
  text-align:center;
  opacity:0;
  transform: translateY(40px);
  transition: all 0.8s ease-out;
}

section.show{
  opacity:1;
  transform: translateY(0);
}

section h2{
  font-size:34px;
  color:#ff7eb3;
  margin-bottom:15px;
}

section p{
  max-width:700px;
  margin:auto;
  color:#777;
  line-height:1.8;
}

/* ABOUT BOX */
.about-box{
  background:white;
  padding:40px;
  border-radius:25px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  border:1px solid #ffe1ef;
  margin-top:30px;
  transition: transform 0.4s ease;
}

.about-box:hover{
  transform: translateY(-5px);
}

/* ================= LAYANAN KAMI ================= */
.services{
  background:#fff;
}

.services-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
  gap:20px;
  margin-top:40px;
}

.service-card{
  background:#fff;
  padding:25px;
  border-radius:20px;
  border:1px solid #ffe1ef;
  box-shadow:0 10px 25px rgba(0,0,0,0.05);
  text-align:left;
  transition:0.3s;
}

.service-card:hover{
  transform:translateY(-8px);
}

.service-card h3{
  color:#ff7eb3;
  font-size:17px;
  margin-bottom:8px;
}

.service-card p{
  font-size:14px;
  color:#777;
  line-height:1.7;
}

/* ================= PRODUK ================= */
.products{
  background:#fff;
}

.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
  gap:20px;
  margin-top:40px;
}

.card{
  background:#fff;
  padding:20px;
  border-radius:20px;
  border:1px solid #ffe1ef;
  box-shadow:0 10px 25px rgba(0,0,0,0.05);
  transition:0.3s;
  text-align:left;
}

.card:hover{
  transform:translateY(-8px);
}

.product-img{
  width:100%;
  height:180px;
  object-fit:cover;
  border-radius:16px;
  margin-bottom:12px;
  border:1px solid #ffe1ef;
}

.card h3{
  color:#ff7eb3;
  font-size:16px;
}

.card p{
  font-size:14px;
  color:#777;
  margin:10px 0;
}

.card span{
  font-size:16px;
  font-weight:bold;
  color:#333;
}

/* ================= TESTIMONI ================= */
.testimonial-section{
  background:#fff7fb;
  padding:60px 0;
}

.testimonial-section h2{
  text-align:center;
  font-size:28px;
  color:#ff7eb3;
}

.testimonial-section p{
  text-align:center;
  color:#666;
  margin-top:8px;
}

.testimonial-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:20px;
  margin-top:40px;
}

.testimonial-card{
  background:white;
  padding:25px;
  border-radius:20px;
  border:1px solid #ffe1ef;
  box-shadow:0 10px 25px rgba(0,0,0,0.05);
  text-align:left;
  transition:0.3s;
}

.testimonial-card:hover{
  transform:translateY(-8px);
}

.testimonial-card p{
  font-size:14px;
  color:#666;
  line-height:1.7;
}

.testimonial-stars{
  color:#ffb703;
  font-size:15px;
  margin-top:8px;
}

.testimonial-user{
  display:flex;
  align-items:center;
  margin-top:15px;
  gap:12px;
}

.testimonial-user img{
  width:48px;
  height:48px;
  border-radius:50%;
  object-fit:cover;
  border:2px solid #ff7eb3;
}

.testimonial-user h4{
  font-size:15px;
  color:#ff7eb3;
}

.testimonial-user small{
  font-size:12px;
  color:#777;
}

/* CONTACT INFO */
.contact-box{
  max-width:600px;
  margin:30px auto;
  background:white;
  padding:30px;
  border-radius:20px;
  border:1px solid #ffe1ef;
  box-shadow:0 10px 30px rgba(0,0,0,0.05);
  transition: transform 0.4s ease;
}

.contact-box:hover{
  transform: translateY(-5px);
}

.contact-box p{
  font-size:16px;
  margin-bottom:15px;
}

.contact-box i{
  color:#ff7eb3;
  margin-right:8px;
}

/* FOOTER */
.footer{
  background:#fff0f6;
  padding:50px 0 20px;
  margin-top:60px;
}

.footer-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:30px;
  text-align:left;
}

.footer h3{
  color:#ff7eb3;
  margin-bottom:12px;
}

.footer p, .footer a{
  font-size:14px;
  color:#666;
  text-decoration:none;
  display:block;
  margin-bottom:8px;
}

.footer a:hover{
  color:#ff7eb3;
}

.footer-social a{
  font-size:22px;
  color:#ff7eb3;
  margin-right:12px;
  text-decoration:none;
}

.footer-social a:hover{
  color:#ff4f9a;
}

.footer-bottom{
  text-align:center;
  margin-top:30px;
  font-size:13px;
  color:#999;
  border-top:1px solid #ffd6e8;
  padding-top:15px;
}
</style>
</head>

<body>

<header>
  <div class="container navbar">
    <div class="logo"><i class="fa-solid fa-seedling"></i> Luxury Florist</div>
    <nav>
      <a href="beranda">Beranda</a>
      <a href="#tentang">Tentang</a>
      <a href="#layanan">Layanan</a>
      <a href="#produk">Produk</a>
      <a href="#testimoni">Testimoni</a>
      <a href="#kontak">Kontak</a>
    </nav>
  </div>
</header>

<section class="hero">
  <img id="heroImage" src="includes/assets/images/hero2.png" class="hero-bg" alt="Hero Background">
  <div class="container">
    <h1>Bunga Indah untuk Setiap Momen</h1>
    <p>Toko bunga aesthetic pastel untuk hadiah manis dan romantis</p>
    <a href="#produk" class="btn">Lihat Produk</a>
  </div>
</section>

<section id="tentang">
  <div class="container">
    <h2>Tentang Kami</h2>
    <div class="about-box">
      <p><b>Luxury Florist</b> adalah florist modern yang menyediakan berbagai buket bunga, flower box, dan gift set premium untuk berbagai acara seperti ulang tahun, anniversary, wisuda, hingga wedding.

Dengan konsep desain yang elegan dan sentuhan aesthetic, setiap rangkaian bunga kami dibuat dengan detail dan penuh cinta, sehingga mampu memberikan kesan mewah dan tak terlupakan bagi penerima.</p>
      <p style="margin-top:12px;">
        Kami percaya bahwa <b>setiap bunga punya cerita</b>.
      </p>
    </div>
  </div>
</section>

<section id="layanan" class="services">
  <div class="container">
    <h2>Layanan Kami</h2>
    <p>Kami siap bantu kamu menyiapkan rangkaian bunga terbaik</p>

    <div class="services-grid">
      <div class="service-card">
        <h3>Custom Buket</h3>
        <p>Kamu bisa request warna & jenis bunga.</p>
      </div>
      <div class="service-card">
        <h3>Pengiriman Cepat</h3>
        <p>Packaging aman, bisa same day.</p>
      </div>
      <div class="service-card">
        <h3>Gift Add-On</h3>
        <p>Kartu ucapan, boneka, coklat.</p>
      </div>
    </div>
  </div>
</section>

<section id="produk" class="products">
  <div class="container">
    <h2>Produk Kami</h2>

    <div class="grid">
      <div class="card">
        <img src="includes/assets/images/mawar_merah1.jpeg" class="product-img">
        <h3>Buket Red Passion</h3>
        <p>Buket romantis aesthetic.</p>
        <span>Rp 450.000</span>
      </div>

      <div class="card">
        <img src="includes/assets/images/mawar_pink2.jpeg" class="product-img">
        <h3>Buket Rose Elegant</h3>
        <p>Mawar pastel aesthetic.</p>
        <span>Rp 180.000</span>
      </div>

      <div class="card">
        <img src="includes/assets/images/lily_putiih3.jpeg" class="product-img">
        <h3>Soft White Dream</h3>
        <p>Box bunga eksklusif.</p>
        <span>Rp 310.000</span>
      </div>

      <div class="card">
        <img src="includes/assets/images/matahari_kuning4.jpeg" class="product-img">
        <h3>Buket Sunflower Cheer</h3>
        <p>Bunga matahari cerah.</p>
        <span>Rp 250.000</span>
      </div>
    </div>
  </div>
</section>

<section id="testimoni" class="testimonial-section">
  <div class="container">
    <h2>Testimoni Pelanggan</h2>
    <p>Apa kata pelanggan tentang Luxury Florist</p>

    <div class="testimonial-grid">
      <div class="testimonial-card">
        <p>"Bunganya cantik banget, awet, dan dikemas rapi. Pelayanan cepat dan ramah. Suka banget!"</p>
        <div class="testimonial-stars">★★★★★</div>
        <div class="testimonial-user">
          <img src="includes/assets/images/reza_andi3.jpeg">
          <div>
            <h4>Reza Andi</h4>
            <small>Blitar</small>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <p>"Pelayanan cepat dan buketnya premium banget."</p>
        <div class="testimonial-stars">★★★★★</div>
        <div class="testimonial-user">
          <img src="includes/assets/images/dinda_ayu1.jpeg">
          <div>
            <h4>Dinda Ayu</h4>
            <small>Malang</small>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <p>"Harga murah tapi kualitas mewah. Recommended!"</p>
        <div class="testimonial-stars">★★★★★</div>
        <div class="testimonial-user">
          <img src="includes/assets/images/riska_putri2.jpeg">
          <div>
            <h4>Riska Putri</h4>
            <small>Surabaya</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="kontak">
  <div class="container">
    <h2>Hubungi Kami</h2>
    <div class="contact-box">
      <p><i class="fa-solid fa-phone"></i> 0881-0269-82227</p>
      <p><i class="fa-solid fa-envelope"></i> luxury@florist.com</p>
      <p><i class="fa-solid fa-location-dot"></i> Blitar, Indonesia</p>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="container footer-grid">
    <div>
      <h3>Luxury Florist</h3>
      <p>Toko bunga aesthetic premium.</p>
    </div>

    <div>
      <h3>Menu</h3>
      <a href="beranda">Beranda</a>
      <a href="#tentang">Tentang</a>
      <a href="#layanan">Layanan</a>
      <a href="#produk">Produk</a>
      <a href="#testimoni">Testimoni</a>
      <a href="#kontak">Kontak</a>
    </div>

    <div>
      <h3>Kontak</h3>
      <p>0881-0269-82227</p>
      <p>Blitar, Indonesia</p>
      <p>luxury@florist.com</p>
    </div>

    <div>
      <h3>Sosial Media</h3>
      <div class="footer-social">
        <a href="javascript:void(0)"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://wa.me/62881026982227" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="javascript:void(0)"><i class="fa-brands fa-facebook"></i></a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    © 2026 Luxury Florist • All Rights Reserved
  </div>
</footer>

<!-- SCRIPT ANIMASI -->
<script>
const hero = document.getElementById("heroImage");
hero.addEventListener("error", function () {
  hero.src = "https://images.unsplash.com/photo-1526045431048-f857369baa09?auto=format&fit=crop&w=1600&q=80";
});

// Scroll animation
const sections = document.querySelectorAll("section");
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      entry.target.classList.add("show");
    }
  });
},{threshold:0.2});
sections.forEach(sec => observer.observe(sec));
</script>

</body>
</html>
