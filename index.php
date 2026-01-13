<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Metadata -->
  <meta name="keywords" content="VannStore, toko roti">
  <meta name="description" content="Website VannStore">

  <link rel="shortcut icon" href="assets/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="styles/bootstrap.min.css">
  <link rel="stylesheet" href="styles/styles.css">
  <title>Langkah Kopi</title>
</head>
<body>

<nav class="navbar fixed-top navbar-expand-lg navbar-light bg-light p-100">
    <a class="navbar-brand" href="#">
        <img src="assets/icon.png" width="80" height="80" class="d-inline-block align-top" alt="">
    </a>
    <p class="h4 text-black">Langkah kopi</p>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="ml-auto navbar-nav">
            <li class="nav-item active">
          
                <a class="nav-link" href="#banner">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#menu">Menu</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#contact">Kontak</a>
            </li>
        </ul>
    </div>
</nav>

<div id="banner" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#banner" data-slide-to="0" class="active"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="assets/tempat.jpg" class="d-block w-100 h-100" alt="Kopi Kita Banner">
            <div class="carousel-caption d-none d-md-block">
                <h5>Langkah Kopi</h5>
                <p>Setiap Langkah, ada cerita. Setiap cerita, ada secangkir kopi</p>
            </div>
        </div>
    </div>
</div>

  <div class="row">  
    <div class="col-lg-8">
      <h2 id="menu" class="font-weight-normal p-50 text-center" style="padding-top: 100px">Menu <b>Kami</b></h2>
  <!-- Menu -->
      <div class="row p-5" id="menu-section">
        <div class="col-lg-12">
          <h3 class="font-weight-normal mb-3 mt-3">Minuman</h3>
          <div id="adrink" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
              <li data-target="#adrink" data-slide-to="0" class="active"></li>
              <li data-target="#adrink" data-slide-to="1"></li>
              <li data-target="#adrink" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="assets/coffe.png" class="d-block w-100" alt="Drink">
              </div>
              <div class="carousel-item">
                <img src="assets/bartender.png" class="d-block w-100" alt="Drink">
              </div>
              <div class="carousel-item">
                <img src="assets/cafe.png" class="d-block w-100" alt="Drink">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-target="#adrink" data-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="sr-only">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-target="#adrink" data-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="sr-only">Next</span>
            </button>
          </div>
        </div>

        <div class="col-lg-12">
          <h3 class="font-weight-normal mb-3 mt-3">Makanan</h3>
          <div id="food" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
              <li data-target="#food" data-slide-to="0" class="active"></li>
              <li data-target="#food" data-slide-to="1"></li>
              <li data-target="#food" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="assets/makanaan.png" class="d-block w-100" alt="Food">
              </div>
              <div class="carousel-item">
                <img src="assets/bartender.png" class="d-block w-100" alt="Food">
              </div>
              <div class="carousel-item">
                <img src="assets/cafe.png" class="d-block w-100" alt="Food">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-target="#food" data-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="sr-only">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-target="#food" data-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="sr-only">Next</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Profil -->
      <h2 id="profile" class="font-weight-normal text-center p-5" style="padding-top: 100px">Profil <b>Kami</b></h2>
      <div class="row p-5">
        <div class="col-lg-12" style="padding-right: 0;">
          <p class="text-center">
          Tempat nongkrong santai, cerita ngalir, kopi jadi teman.
          Setiap langkah mampir, selalu ada rasa baru yang bisa dinikmati.
          </p>
          <iframe class="mt-4" width="100%" height="400"
            src="https://www.youtube.com/embed/RycqbPnw9Vw"
            title="YouTube video player" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen></iframe>
        </div>
      </div>
    </div>
<!-- Komentar Pelanggan -->
    <div class="col-lg-4 p-3 bg-light" style="margin-top: 100px">
      <div class="card mb-3" style="width: 100%">
        <div class="card-body">
          <h5 class="card-title">Bima</h5>
          <h6 class="card-subtitle mb-2 text-muted">Pelanggan Langkah Kopi</h6>
          <p class="card-text">Tempatnya adem, suasananya bikin betah. Cocok banget buat kerja sambil ngopi.</p>
          <a href="#" class="card-link">Pelayanan Baik</a>
          <a href="#" class="card-link">Rasa Mantap</a>
        </div>
      </div>
  
      <div class="card mb-3" style="width: 100%">
        <div class="card-body">
          <h5 class="card-title">Rani</h5>
          <h6 class="card-subtitle mb-2 text-muted">Pelanggan Lnagkah Kopi</h6>
          <p class="card-text">Kopinya enak, baristanya ramah, rasanya selalu konsisten tiap kali datang.</p>
          <a href="#" class="card-link">Pelayanan Baik</a>
          <a href="#" class="card-link">Rasa Otentik</a>
        </div>
      </div>

      <div class="card mb-3" style="width: 100%">
        <div class="card-body">
          <h5 class="card-title">Andra</h5>
          <h6 class="card-subtitle mb-2 text-muted">Pelanggan Langkah Kopi</h6>
          <p class="card-text">arganya pas di kantong, tapi rasa kopinya bintang lima</p>
          <a href="#" class="card-link">Pelayanan Baik</a>
          <a href="#" class="card-link">Rasa Makanan yang Unik</a>
        </div>
      </div>
      
      <div class="card mb-3" style="width: 100%">
        <div class="card-body">
          <h5 class="card-title">Sinta</h5>
          <h6 class="card-subtitle mb-2 text-muted">Pelanggan Langkah Kopi</h6>
          <p class="card-text">Kalau lagi penat, mampir ke sini bikin hati adem. Kopinya ngena banget</p>
          <a href="#" class="card-link">Pelayanan Baik</a>
          <a href="#" class="card-link">Rasa Otentik</a>
        </div>
      </div>

      <div class="card mb-3" style="width: 100%">
        <div class="card-body">
          <h5 class="card-title">Dodi</h5>
          <h6 class="card-subtitle mb-2 text-muted">Pelanggan Langkah Kopi</h6>
          <p class="card-text">Paling suka nongkrong di sini sama temen-temen, tempatnya cozy banget</p>
          <a href="#" class="card-link">Pelayanan Baik</a>
          <a href="#" class="card-link">Rasa Otentik</a>
        </div>
      </div>

      <div class="card mb-3" style="width: 100%">
        <div class="card-body">
          <h5 class="card-title">Maya</h5>
          <h6 class="card-subtitle mb-2 text-muted">Pelanggan Langkah Kopi</h6>
          <p class="card-text">Langkah Kopi selalu jadi pilihan tiap butuh tempat santai. Simple tapi ngangenin.</p>
          <a href="#" class="card-link">Pelayanan Baik</a>
          <a href="#" class="card-link">Rasa Otentik</a>
        </div>
      </div>
    </div>
  </div>

  <div id="contact" class="p-100" style="margin-top: 100px;">
  <h2 class="text-center font-weight-normal">Kontak <b>Kami</b></h2>
  
  <div class="row">
    <div class="col-lg-12">
      <div class="mb-3 border-solid border-bottom">
        <h3 class="font-weight-normal">Langkah Kopi</h3>
        <p>
        Kami di Langkah Kopi percaya bahwa setiap langkah kecil menuju tempat ini adalah awal dari cerita baru. Karena itu, kami ingin selalu dekat dengan pelanggan—bukan hanya lewat secangkir kopi, tapi juga lewat komunikasi yang hangat.
        </p>
      </div>

      <div class="mb-4 border-solid border-bottom">
        <div class="row mb-3">
          <div class="col-sm">
            <div class="row">
              <div class="col-xs-3 col-sm-3">
                <img src="assets/instagram.png" width="30" height="30" alt="Instagram" draggable="false">
              </div>
              <div class="col-xs-9 col-sm-9">
                <p>@Langkah Kopi</p>
              </div>
            </div>
          </div>
          <div class="col-sm">
            <div class="row">
              <div class="col-xs-3 col-sm-3">
                <img src="assets/tyo.png" width="30" height="30" alt="Instagram" draggable="false">
              </div>
              <div class="col-xs-9 col-sm-9">
                <p>@Langkah Kopi</p>
              </div>
            </div>
          </div>
          <div class="col-sm">
            <div class="row">
              <div class="col-xs-3 col-sm-3">
                <img src="assets/too.png" width="30" height="30" alt="Instagram" draggable="false">
              </div>
              <div class="col-xs-9 col-sm-9">
                <p>@Langkah Kopi</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="mb-3">
        <h3 class="font-weight-normal">Berlangganan Sekarang</h3>
        <button class="btn btn-danger mb-5">Klik</button>
      </div>

      <div class="col-lg-12">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3014.9644841645745!2d111.98160657357059!3d-7.2286099709838965!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e782944ec8d516b%3A0xc3da165e5d880f99!2sWARUNG%20SOR%20NONGKO!5e1!3m2!1sen!2sid!4v1758556347421!5m2!1sen!2sid" width="1100" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
</div> 

<footer class="mt-5 bg-dark d-flex justify-content-center align-items-center" style="height: 96px;">
  <p style="margin-bottom: 0;" class="text-light"> 2020 &copy; Vennzzz</p>
</footer>
  <script src="scripts/jquery-3.7.1.min.js"></script>
  <script src="scripts/bootstrap.bundle.min.js"></script>
</body>
</html>
