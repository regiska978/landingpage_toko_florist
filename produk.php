<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Semua Produk - Luxury Florist</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Poppins', sans-serif;
}

body{
  background:#fff7fb;
  color:#444;
}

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

/* PRODUK PAGE */
.page-title{
  padding-top:120px;
  text-align:center;
}

.page-title h1{
  font-size:36px;
  color:#ff7eb3;
}

.page-title p{
  color:#777;
  margin-top:10px;
}

.products{
  padding:60px 0;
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
  transform:translateY(-6px);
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

.order-btn{
  display:inline-block;
  margin-top:12px;
  padding:10px 18px;
  background:#ff7eb3;
  color:white;
  border-radius:25px;
  text-decoration:none;
  font-size:14px;
  font-weight:bold;
}

.order-btn:hover{
  background:#ff4f9a;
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
      <a href="index.html">Beranda</a>
      <a href="produk.html">Produk</a>
    </nav>
  </div>
</header>

<div class="page-title container">
  <h1>Semua Produk</h1>
  <p>Pilih buket favorit kamu, semuanya fresh & premium 💐</p>
</div>

<section class="products">
  <div class="container">

    <div class="grid">

      <div class="card">
        <img src="assets/images/produk/buket_mawar_merah.jpg" class="product-img" alt="Buket Pink Dream">
        <h3>Buket Pink Dream</h3>
        <p>Buket romantis aesthetic untuk hadiah pasangan.</p>
        <span>Rp 350.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/rose.jpg" class="product-img" alt="Buket Rose Elegant">
        <h3>Buket Rose Elegant</h3>
        <p>Mawar premium dengan sentuhan elegan & classy.</p>
        <span>Rp 420.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/pastel.jpg" class="product-img" alt="Buket Pastel Blossom">
        <h3>Buket Pastel Blossom</h3>
        <p>Warna pastel lembut, cocok untuk ulang tahun.</p>
        <span>Rp 300.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/graduation.jpg" class="product-img" alt="Buket Graduation Bloom">
        <h3>Buket Graduation Bloom</h3>
        <p>Buket wisuda dengan packaging lucu dan manis.</p>
        <span>Rp 280.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/sunflower.jpg" class="product-img" alt="Buket Sunflower Cheer">
        <h3>Buket Sunflower Cheer</h3>
        <p>Bunga matahari cerah buat mood booster.</p>
        <span>Rp 320.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/lily.jpg" class="product-img" alt="Buket Lily White Luxury">
        <h3>Buket Lily White Luxury</h3>
        <p>Lily putih mewah, cocok untuk acara formal.</p>
        <span>Rp 450.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/tulip.jpg" class="product-img" alt="Buket Tulip Sweet">
        <h3>Buket Tulip Sweet</h3>
        <p>Tulip manis dengan nuansa soft dan elegan.</p>
        <span>Rp 500.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/mix.jpg" class="product-img" alt="Buket Mix Flowers Premium">
        <h3>Buket Mix Flowers Premium</h3>
        <p>Kombinasi bunga segar pilihan, super cantik.</p>
        <span>Rp 380.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/box.jpg" class="product-img" alt="Flower Box Luxury">
        <h3>Flower Box Luxury</h3>
        <p>Box bunga premium, cocok buat gift mewah.</p>
        <span>Rp 550.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/anniversary.jpg" class="product-img" alt="Buket Anniversary Love">
        <h3>Buket Anniversary Love</h3>
        <p>Rangkaian romantis untuk anniversary & valentine.</p>
        <span>Rp 480.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/mini.jpg" class="product-img" alt="Buket Mini Cute">
        <h3>Buket Mini Cute</h3>
        <p>Buket kecil minimalis, murah tapi tetap aesthetic.</p>
        <span>Rp 150.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

      <div class="card">
        <img src="assets/images/produk/table.jpg" class="product-img" alt="Table Flower Decoration">
        <h3>Table Flower Decoration</h3>
        <p>Dekorasi meja cantik untuk event & rumah.</p>
        <span>Rp 250.000</span><br>
        <a class="order-btn" href="https://wa.me/62881026982227" target="_blank">
          <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
        </a>
      </div>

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
      <a href="index.html">Beranda</a>
      <a href="produk.html">Produk</a>
    </div>

    <div>
      <h3>Kontak</h3>
      <p><i class="fa-solid fa-phone"></i> 0881-0269-82227</p>
      <p><i class="fa-solid fa-location-dot"></i> Blitar, Indonesia</p>
      <p><i class="fa-solid fa-envelope"></i> luxury@florist.com</p>
    </div>

    <div>
      <h3>Sosial Media</h3>
      <div class="footer-social">
        <a href="https://instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://wa.me/62881026982227" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="https://facebook.com/" target="_blank"><i class="fa-brands fa-facebook"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    © 2026 Luxury Florist • All Rights Reserved
  </div>
</footer>

</body>
</html>
