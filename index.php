<?php
// Pengaturan Koneksi Database
$host     = "localhost";
$username = "root";           // Ganti jika di hosting asli
$password = "";               // Ganti jika di hosting asli
$database = "db_jf_transport"; // Nama database Anda

$koneksi = mysqli_connect($host, $username, $password, $database);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JF Transport Jogja - Rental Mobil & Paket Wisata</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="#">
            <img src="logo.jf.png" alt="Logo JF" height="45" class="me-2">
            JF TRANSPORT JOGJA
        </a>
        <button class="navbar-toggler bg-light border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-white fw-medium mx-2" href="#">Beranda</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-medium mx-2" href="#layanan">Layanan</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-medium mx-2" href="#mobil">Armada</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-medium mx-2" href="#paket">Paket Wisata</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-medium mx-2" href="#testimoni">Testimoni</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-medium mx-2" href="#blog">Blog</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-medium mx-2" href="#kontak">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container hero-content text-center text-lg-start">
        <div class="row align-items-center justify-content-center">
            
            <div class="col-lg-10 text-section mx-auto text-center">
                <div class="glass-badge mb-4">
                    📍 Transportasi & Rental Mobil Wisata Jogja
                </div>
                <h1 class="display-3 fw-extrabold text-white">Temani Perjalanan Anda Menjelajahi Yogyakarta</h1>
                <p class="mt-4 lead text-light max-w-800 mx-auto">
                    JF Transport Jogja melayani rental mobil, city tour, antar jemput bandara, perjalanan bisnis, dan wisata keluarga dengan armada terbaik serta driver profesional yang ramah.
                </p>
                <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">
                    <a href="#mobil" class="btn btn-success btn-lg px-4 py-3 fw-bold">Lihat Armada</a>
                    <a href="#paket" class="btn btn-outline-light btn-lg px-4 py-3 fw-bold">Paket Wisata</a>
                </div>
                
                <div class="hero-stats d-flex justify-content-center gap-3 mt-5 flex-wrap">
                    <div class="stat-box text-center p-3 rounded-3 glass-card">
                        <h2 class="fw-bold m-0">500+</h2>
                        <small>Mobil Selesai</small>
                    </div>
                    <div class="stat-box text-center p-3 rounded-3 glass-card">
                        <h2 class="fw-bold m-0">50+</h2>
                        <small>Mobil Layanan</small>
                    </div>
                    <div class="stat-box text-center p-3 rounded-3 glass-card">
                        <h2 class="fw-bold m-0">24/7</h2>
                        <small>Layanan</small>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<section id="layanan" class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Layanan Kami</h2>
            <p class="text-muted">Solusi perjalanan terbaik untuk kebutuhan Anda</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-3">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-car-front-fill"></i></div>
                    <h5>Rental Mobil</h5>
                    <p>Lepas kunci atau dengan driver harian/bulanan.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-airplane-fill"></i></div>
                    <h5>Airport Transfer</h5>
                    <p>Antar jemput bandara YIA & Adisutjipto nyaman.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-map-fill"></i></div>
                    <h5>City Tour</h5>
                    <p>Custom rute wisata Jogja sesuka hati Anda.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-person-badge-fill"></i></div>
                    <h5>Driver Profesional</h5>
                    <p>Ramah, berpengalaman, dan berwawasan luas.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="mobil" class="py-5 bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Armada Pilihan</h2>
            <p class="text-muted">Mobil bersih, wangi, prima dan terawat demi keselamatan Anda</p>
        </div>
        <div class="row g-4">
            
            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="brio.jpg" alt="Honda Brio">
                    <div class="p-4">
                        <h4>Honda Brio</h4>
                        <div class="price">Rp300.000 / Hari</div>
                        <p class="mt-2 text-muted">Mobil keluarga irit, lincah, dan handal untuk jalanan perkotaan.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalBrio">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Honda%20Brio" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="avanza-grand.jpg" alt="Toyota Avanza Grand">
                    <div class="p-4">
                        <h4>Toyota Avanza Grand</h4>
                        <div class="price">Rp350.000 / Hari</div>
                        <p class="mt-2 text-muted">Pilihan legendaris untuk perjalanan keluarga yang nyaman dan efisien.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalAvanzaGrand">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Toyota%20Avanza%20Grand" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="avanza-facelift.jpg" alt="Toyota Avanza Facelift">
                    <div class="p-4">
                        <h4>Toyota Avanza Facelift</h4>
                        <div class="price">Rp450.000 / Hari</div>
                        <p class="mt-2 text-muted">Tampilan lebih modern dan kenyamanan ekstra untuk berkeliling Jogja.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalAvanzaFacelift">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Toyota%20Avanza%20Facelift" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="innova.reborn.jpg" alt="Toyota Innova Reborn">
                    <div class="p-4">
                        <h4>Toyota Innova Reborn</h4>
                        <div class="price">Rp900.000 / Hari</div>
                        <p class="mt-2 text-muted">Pilihan paling favorit untuk kenyamanan perjalanan jarak jauh.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalInnovaReborn">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Toyota%20Innova%20Reborn" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="zenix.jpg" alt="Toyota Innova Zenix">
                    <div class="p-4">
                        <h4>Toyota Innova Zenix</h4>
                        <div class="price">Rp1.300.000 / Hari</div>
                        <p class="mt-2 text-muted">MPV generasi baru dengan kenyamanan kabin premium dan teknologi modern.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalInnovaZenix">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Toyota%20Innova%20Zenix" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="fortuner-gr.jpg" alt="Toyota Fortuner GR">
                    <div class="p-4">
                        <h4>Toyota Fortuner GR</h4>
                        <div class="price">Rp1.800.000 / Hari</div>
                        <p class="mt-2 text-muted">Gagah, tangguh, dan mewah, berjiwa sporty sangat pas untuk kebutuhan bisnis.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalFortunerGR">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Toyota%20Fortuner%20GR" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="alphard-fc.jpg" alt="Toyota Alphard FC">
                    <div class="p-4">
                        <h4>Toyota Alphard FC</h4>
                        <div class="price">Rp3.500.000 / Hari</div>
                        <p class="mt-2 text-muted">Kenyamanan kelas VIP premium eksklusif untuk tamu agung Anda.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalAlphardFC">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Toyota%20Alphard%20FC" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="alphard-hev.jpg" alt="Toyota Alphard HEV">
                    <div class="p-4">
                        <h4>Toyota Alphard HEV</h4>
                        <div class="price">Rp4.000.000 / Hari</div>
                        <p class="mt-2 text-muted">Kemewahan kasta tertinggi dengan teknologi Hybrid yang senyap dan ramah lingkungan.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalAlphardHEV">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Toyota%20Alphard%20HEV" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="rubicon.jpg" alt="Jeep Rubicon">
                    <div class="p-4">
                        <h4>Jeep Rubicon</h4>
                        <div class="price">Rp5.500.000 / Hari</div>
                        <p class="mt-2 text-muted">Eksklusivitas, prestise tinggi, tangguh, dan sangat berkelas untuk momen spesial.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalRubicon">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Jeep%20Rubicon" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="hiace-commuter.jpg" alt="Hiace Commuter">
                    <div class="p-4">
                        <h4>Hiace Commuter</h4>
                        <div class="price">Rp1.300.000 / Hari</div>
                        <p class="mt-2 text-muted">Kapasitas hingga 13 penumpang, andalan wisata rombongan keluarga besar.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalHiaceCommuter">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Hiace%20Commuter" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="hiace-premio.jpg" alt="Hiace Premio">
                    <div class="p-4">
                        <h4>Hiace Premio</h4>
                        <div class="price">Rp1.500.000 / Hari</div>
                        <p class="mt-2 text-muted">Kombinasi sempurna antara kapasitas besar dan kenyamanan berkendara modern.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalHiacePremio">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Hiace%20Premio" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="hiace-luxury.jpg" alt="Hiace Luxury">
                    <div class="p-4">
                        <h4>Hiace Luxury</h4>
                        <div class="price">Rp2.500.000 / Hari</div>
                        <p class="mt-2 text-muted">Kabin mewah dengan captain seat, berasa kelas VIP untuk perjalanan rombongan.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalHiaceLuxury">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Hiace%20Luxury" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="granmax-pickup.jpg" alt="Gran Max Pick Up">
                    <div class="p-4">
                        <h4>Gran Max Pick Up</h4>
                        <div class="price">Rp250.000 / Hari</div>
                        <p class="mt-2 text-muted">Bak terbuka yang luas, sangat tangguh untuk kebutuhan angkutan barang Anda.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalGranmaxPickup">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Gran%20Max%20Pick%20Up" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="car-card h-100">
                    <img src="granmax-blindvan.jpg" alt="Daihatsu Granmax Blindvan">
                    <div class="p-4">
                        <h4>Daihatsu Granmax Blindvan</h4>
                        <div class="price">Rp350.000 / Hari</div>
                        <p class="mt-2 text-muted">Kabin tertutup ekstra luas, aman terlindung dari cuaca untuk logistik & barang berharga.</p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success w-50" data-bs-toggle="modal" data-bs-target="#modalGranmaxBlindvan">Detail</button>
                            <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20pesan%20Daihatsu%20Granmax%20Blindvan" class="btn btn-success w-50">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="paket" class="py-5">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Paket Wisata Terpopuler</h2>
            <p class="text-muted">Liburan seru tanpa ribet, bebas pilih destinasi favoritmu di Yogyakarta & sekitarnya</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 1</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Candi Borobudur</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Vw Borobudur</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Kopi Klothok</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Malioboro</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%201" class="btn btn-outline-success w-100 mt-4">Pesan Paket 1</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 2</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Lava Tour Merapi</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Bhumi Merapi</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Candi Prambanan</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Piqnic Land</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%202" class="btn btn-outline-success w-100 mt-4">Pesan Paket 2</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 3</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Tamansari</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Candi Prambanan</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Tebing Breksi</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Embung G.Api Purba</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%203" class="btn btn-outline-success w-100 mt-4">Pesan Paket 3</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 4</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Candi Prambanan</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Hutan Pinus</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Gumuk Pasir</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Obelix Sea View</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%204" class="btn btn-outline-success w-100 mt-4">Pesan Paket 4</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 5</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Vw Borobudur</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Ibarbo Park</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Bhumi Merapi</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Malioboro</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%205" class="btn btn-outline-success w-100 mt-4">Pesan Paket 5</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 6</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>On The Rock</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pantai Mesra</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Puncak Segoro</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Obelix Sea View</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%206" class="btn btn-outline-success w-100 mt-4">Pesan Paket 6</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 7</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Tumpeng Menoreh</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Menoreh Dream Land</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Geblek Pari</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Malioboro</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%207" class="btn btn-outline-success w-100 mt-4">Pesan Paket 7</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 8</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pantai Timang</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>De rocka Beach</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Gesing Wonderland</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Obelix Sea View</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%208" class="btn btn-outline-success w-100 mt-4">Pesan Paket 8</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 9</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Tamansari</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Piqnic Land</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Gumuk Pasir</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Obelix Sea View</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%209" class="btn btn-outline-success w-100 mt-4">Pesan Paket 9</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-primary position-absolute top-0 end-0 m-3 fs-6">600k</div>
                    <h5 class="fw-bold text-success mb-3">Paket 10</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Goa Pindul</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pantai Mesra</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Heha Ocean</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Malioboro</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Paket%2010" class="btn btn-outline-success w-100 mt-4">Pesan Paket 10</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-white position-relative">
                    <div class="badge bg-danger position-absolute top-0 end-0 m-3 fs-6">1.000k</div>
                    <h5 class="fw-bold text-danger mb-3">Dieng Trip</h5>
                    <ul class="list-unstyled text-muted plan-list">
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i>Sikunir Sunrise</li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i>Batu Ratapan</li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i>Kawah Sikidang</li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i>Telaga Menjer</li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i>Pusat Oleh - Oleh</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Saya%20tertarik%20dengan%20Dieng%20Trip" class="btn btn-outline-danger w-100 mt-4">Pesan Dieng Trip</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="package-card h-100 border p-4 rounded-3 shadow-sm bg-warning-subtle position-relative">
                    <div class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 fs-6">Custom</div>
                    <h5 class="fw-bold text-dark mb-3">Paket by Request</h5>
                    <ul class="list-unstyled text-dark plan-list">
                        <li><i class="bi bi-star-fill text-warning me-2"></i>Bebas Pilih Wisata</li>
                        <li><i class="bi bi-star-fill text-warning me-2"></i>Kids Friendly</li>
                        <li><i class="bi bi-star-fill text-warning me-2"></i>Wisata Religi</li>
                        <li><i class="bi bi-star-fill text-warning me-2"></i>Pantai/Alam</li>
                    </ul>
                    <a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport,%20saya%20ingin%20request%20custom%20paket%20wisata" class="btn btn-warning w-100 mt-4 fw-bold">Hubungi Admin</a>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="testimoni" class="py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Apa Kata Mereka?</h2>
            <p class="text-muted">Ulasan asli dari para pelanggan setia JF Transport Jogja yang tersimpan di sistem</p>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <div class="alert alert-success alert-dismissible fade show text-center mb-4" role="alert">
                <strong>Terima kasih!</strong> Ulasan dan rating Anda berhasil disimpan.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] == 'gagal'): ?>
            <div class="alert alert-danger alert-dismissible fade show text-center mb-4" role="alert">
                <strong>Gagal!</strong> Harap isi semua kolom pada form ulasan dengan lengkap.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4 justify-content-center mb-5">
            <?php
            if ($koneksi) {
                $ambil_data = mysqli_query($koneksi, "SELECT * FROM testimoni ORDER BY id DESC LIMIT 6");
                if (mysqli_num_rows($ambil_data) > 0) {
                    while($data = mysqli_fetch_array($ambil_data)) {
                        // Mencetak jumlah karakter bintang berdasarkan isi rating (1-5)
                        $bintang = str_repeat("⭐", $data['rating']);
            ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 p-4 border rounded-3 shadow-sm bg-white">
                                <div class="text-warning mb-2" style="letter-spacing: 2px;"><?php echo $bintang; ?></div>
                                <p class="text-muted small italic mb-3">"<?php echo htmlspecialchars($data['komentar']); ?>"</p>
                                <hr class="text-black-50">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($data['nama']); ?></h6>
                                    <span class="text-muted" style="font-size: 11px;"><?php echo date('d M Y', strtotime($data['tanggal'])); ?></span>
                                </div>
                            </div>
                        </div>
            <?php 
                    }
                } else {
                    echo '<div class="col-12 text-center text-muted"><p class="fs-5">Belum ada ulasan di database. Yuk, jadi yang pertama memberikan penilaian!</p></div>';
                }
            } else {
                echo '<div class="col-12 text-center text-danger"><p>Gagal terhubung ke database. Pastikan servis MySQL di XAMPP sudah di-start.</p></div>';
            }
            ?>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border p-4 rounded-4 shadow-sm bg-white">
                    <h4 class="fw-bold text-center mb-4 text-dark">Berikan Penilaian Liburan Anda</h4>
                    <form action="simpan-rating.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control py-2" required placeholder="Masukkan nama Anda">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Rating Layanan</label>
                            <select name="rating" class="form-select py-2" required>
                                <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas / Rekomendasi)</option>
                                <option value="4">⭐⭐⭐⭐ (Puas dengan Pelayanan)</option>
                                <option value="3">⭐⭐⭐ (Cukup / Standar)</option>
                                <option value="2">⭐⭐ (Kurang Memuaskan)</option>
                                <option value="1">⭐ (Sangat Kecewa)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Tulis Ulasan / Pengalaman</label>
                            <textarea name="komentar" class="form-control" rows="4" required placeholder="Ceritakan keseruan perjalanan Anda bersama JF Transport Jogja..."></textarea>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" name="submit" class="btn btn-success px-5 py-2 fw-bold w-100">Kirim Ulasan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<section id="blog" class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Blog & Info Wisata</h2>
            <p class="text-muted">Tips liburan dan rekomendasi destinasi terupdate di Yogyakarta</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="blog-card h-100">
                    <img src="blog1.png" alt="Blog 1" class="w-100">
                    <div class="p-4">
                        <small class="fw-bold text-teal-custom">Tips Liburan</small>
                        <h5 class="mt-2"><a href="#" class="text-decoration-none text-dark fw-bold">5 Kuliner Legendaris Jogja yang Wajib Dikunjungi</a></h5>
                        <p class="text-muted mt-2 small">Sebelum berangkat hunting gudeg atau sate klatak, pastikan kamu memperhatikan beberapa hal ini...</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="blog-card h-100">
                    <img src="blog2.png" alt="Blog 2" class="w-100">
                    <div class="p-4">
                        <small class="fw-bold text-teal-custom">Destinasi</small>
                        <h5 class="mt-2"><a href="#" class="text-decoration-none text-dark fw-bold">Eksplorasi Keindahan Obelix Hills, Tempat Sunset Aesthetic</a></h5>
                        <p class="text-muted mt-2 small">Jogja lantai dua selalu menawarkan pemandangan menakjubkan. Salah satunya adalah bukit indah ini...</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="blog-card h-100">
                    <img src="blog3.png" alt="Blog 3" class="w-100">
                    <div class="p-4">
                        <small class="fw-bold text-teal-custom">Panduan Rental</small>
                        <h5 class="mt-2"><a href="#" class="text-decoration-none text-dark fw-bold">Sewa Mobil dengan Driver Jauh Lebih Hemat?</a></h5>
                        <p class="text-muted mt-2 small">Bagi yang ingin bersantai menikmati kota tanpa lelah menyetir di kemacetan, mari simak alasannya...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer id="kontak">
    <div class="container">
        <div class="row g-4 text-center text-lg-start">
            <div class="col-lg-4">
                <h4>JF TRANSPORT JOGJA</h4>
                <p>Layanan rental mobil terpercaya, penyedia city tour, antar jemput bandara dan perjalanan pariwisata terbaik bergaransi di Yogyakarta.</p>
            </div>
            <div class="col-lg-4">
                <h5>Kontak Admin</h5>
                <p><i class="bi bi-whatsapp me-2"></i> 0857-3787-7114</p>
                <p><i class="bi bi-envelope me-2"></i> lalusudrajatt@gmail.com</p>
                <p><i class="bi bi-geo-alt me-2"></i> Maguwoharjo</p>
            </div>
            <div class="col-lg-4">
                <h5>Media Sosial</h5>
                <div class="d-flex justify-content-center justify-content-lg-start gap-2">
                    <a href="https://www.instagram.com/lalusudrajatt?igsh=MWgxaXN4aDhkZWtncQ%3D%3D&utm_source=qr" class="social-icon" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://www.facebook.com/share/1JZ4GXDwfL/?mibextid=wwXIfr" class="social-icon" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.tiktok.com/@lalusudrajatt?_r=1&_t=ZS-97b25BM9ONN" class="social-icon" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-tiktok"></i>
                    </a>
                </div>
            </div>
        </div>
        <hr class="mt-5">

        <div class="footer-bottom">
            <p class="copyright mb-2">
                &copy; 2026 <strong>JF Transport Jogja</strong>. All Rights Reserved.
            </p>
            <p class="footer-credit mb-0">
                Designed &amp; Developed by <a href="https://portofolioarifinnur.vercel.app/" target="_blank">Ripin</a>
            </p>
        </div>
    </div>
</footer>

<a href="https://wa.me/6285737877114?text=Halo%20JF%20Transport" class="wa-float" target="_blank">
    <i class="bi bi-whatsapp"></i>
</a>

<div class="modal fade" id="modalBrio" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Honda Brio</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="brio.jpg" alt="Honda Brio" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 4-5 Penumpang</li>
            <li>Mesin: 1.200cc i-VTEC (Lincah & Sangat Irit)</li>
            <li>Fasilitas: AC Dingin, Audio System Player</li>
            <li>Layanan: Pilihan Lepas Kunci atau dengan Driver</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp300.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Honda%20Brio" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAvanzaGrand" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Toyota Avanza Grand</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="avanza-grand.jpg" alt="Toyota Avanza Grand" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 6-7 Penumpang</li>
            <li>Mesin: 1.300cc Dual VVT-i Tangguh</li>
            <li>Fasilitas: AC Double Blower, Kabin Luas</li>
            <li>Layanan: Termasuk Driver / Lepas Kunci</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp350.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Avanza%20Grand" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAvanzaFacelift" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Toyota Avanza Facelift</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="avanza-facelift.jpg" alt="Toyota Avanza Facelift" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 6-7 Penumpang</li>
            <li>Mesin: 1.300cc / 1.500cc Desain Terbaru</li>
            <li>Fasilitas: Suspensi Lebih Nyaman, Audio Modern</li>
            <li>Layanan: Unit Prima + Driver Profesional</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp450.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Avanza%20Facelift" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalInnovaReborn" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Toyota Innova Reborn</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="innova.reborn.jpg" alt="Toyota Innova Reborn" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 7 Penumpang</li>
            <li>Mesin: 2.400cc Diesel Turbo Bertenaga Tinggi</li>
            <li>Fasilitas: Suspensi Premium, Kabin Sangat Kedap & Dingin</li>
            <li>Layanan: Supir Ramah + BBM</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp900.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Innova%20Reborn" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalInnovaZenix" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Toyota Innova Zenix</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="zenix.jpg" alt="Toyota Innova Zenix" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 7 Penumpang kelas Premium</li>
            <li>Mesin: Generasi TNGA Terbaru, Sangat Nyaman</li>
            <li>Fasilitas: AC Digital, USB Port All Row, Interior Elegan</li>
            <li>Layanan: Driver VIP + BBM</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp1.300.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Innova%20Zenix" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalFortunerGR" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Toyota Fortuner GR</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="fortuner-gr.jpg" alt="Toyota Fortuner GR" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 7 Penumpang Executive</li>
            <li>Desain: SUV Tangguh edisi GR Sport yang Mewah</li>
            <li>Fasilitas: Full Leather Seat, Keamanan Berkendara Maksimal</li>
            <li>Layanan: Protokoler/Bisnis Driver VIP + BBM</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp1.800.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Fortuner%20GR" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAlphardFC" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Toyota Alphard FC</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="alphard-fc.jpg" alt="Toyota Alphard FC" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: 6 Penumpang (Captain Seat VIP)</li>
            <li>Fasilitas: Sunroof, Electric Sliding Door, Ambient Lights</li>
            <li>Sangat mewah untuk Pejabat, Pernikahan, maupun Tamu VIP Negara</li>
            <li>Layanan: All In (Mobil Premium + Driver Khusus + BBM)</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp3.500.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Alphard%20FC" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAlphardHEV" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Toyota Alphard HEV</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="alphard-hev.jpg" alt="Toyota Alphard HEV" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: 6 Penumpang VIP Premium Luxury</li>
            <li>Mesin: Hybrid Electric Vehicle (Mesin Senyap, Sangat Nyaman)</li>
            <li>Fasilitas: Kenyamanan Kasta Tertinggi, Teknologi Advanced Terkini</li>
            <li>Layanan: Luxury VIP Service (Mobil + Driver Berpengalaman + BBM)</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp4.000.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Alphard%20HEV" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalRubicon" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Jeep Rubicon</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="rubicon.jpg" alt="Jeep Rubicon" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 4 Kursi Utama</li>
            <li>Desain: Icon Offroad Premium yang Prestisius dan Gagah</li>
            <li>Cocok untuk Prewedding, Wedding, Tamu Spesial, atau Event Eksklusif</li>
            <li>Layanan: Termasuk Driver Profesional Berpengalaman + BBM</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp5.500.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Jeep%20Rubicon" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalHiaceCommuter" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Hiace Commuter</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="hiace-commuter.jpg" alt="Hiace Commuter" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 13 Kursi Penumpang</li>
            <li>Fasilitas: AC Dingin Merata, Reclining Seats, Kabin Luas</li>
            <li>Sangat ideal untuk Wisata Keluarga, Gathering Kantor, atau Ziarah</li>
            <li>Layanan: Termasuk Driver Ramah + BBM</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp1.300.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Hiace%20Commuter" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalHiacePremio" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Hiace Premio</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="hiace-premio.jpg" alt="Hiace Premio" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Maksimal 11-13 Penumpang lapang</li>
            <li>Desain: Semi-Bonnet Modern dengan Keamanan Lebih Tinggi</li>
            <li>Fasilitas: Interior Nyaman & Senyap, AC Handal, Bagasi Cukup</li>
            <li>Layanan: Unit Modern + Driver Profesional + BBM</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp1.500.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Hiace%20Premio" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalHiaceLuxury" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Hiace Luxury</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="hiace-luxury.jpg" alt="Hiace Luxury" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Desain Terbatas (Captain Seat Mewah VIP)</li>
            <li>Fasilitas: Jok Kulit Premium, Audio System Mantap, Ambient Light</li>
            <li>Kenyamanan berkelas eksekutif layaknya hotel berjalan untuk rombongan</li>
            <li>Layanan: Driver Berpengalaman + Unit Luxury + BBM</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp2.500.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Hiace%20Luxury" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalGranmaxPickup" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Gran Max Pick Up</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="granmax-pickup.jpg" alt="Gran Max Pick Up" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Bak terbuka luas untuk barang berat/banyak</li>
            <li>Mesin: 1.300cc / 1.500cc Bertenaga & Handal di segala tanjakan</li>
            <li>Sangat cocok untuk pindahan rumah, angkut logistik event, atau barang wisata</li>
            <li>Layanan: Sewa Unit Harian</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp250.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Gran%20Max%20Pick%20Up" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalGranmaxBlindvan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Daihatsu Granmax Blindvan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img src="granmax-blindvan.jpg" alt="Daihatsu Granmax Blindvan" class="img-fluid rounded mb-3">
        <h6 class="fw-bold">Fasilitas & Spesifikasi:</h6>
        <ul class="text-muted small">
            <li>Kapasitas: Kabin kargo tertutup yang sangat lapang</li>
            <li>Keamanan: Barang bawaan aman dari hujan, terik matahari, dan pencurian</li>
            <li>Sangat ideal untuk ekspedisi, katering, angkutan barang berharga, atau logistik premium</li>
            <li>Layanan: Unit Terawat + Driver / Lepas Kunci</li>
        </ul>
        <hr>
        <h5 class="price fw-bold">Rp350.000 / Hari</h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <a href="https://wa.me/6285737877114?text=Sewa%20Daihatsu%20Granmax%20Blindvan" class="btn btn-success">Booking WA</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.custom-navbar');
        if (window.scrollY > 40) {
            nav.classList.add('navbar-scrolled');
        } else {
            nav.classList.remove('navbar-scrolled');
        }
    });
</script>

</body>
</html>