<?php $products = $products ?? []; ?>
<section class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Skincare Shop</h1>
        <p>Pancarkan kecantikan alamimu dengan perawatan terbaik</p>
        <div class="hero-btn">
            <a href="#products" class="btn-secondary">Lihat Koleksi</a>
        </div>
    </div>
</section>

<section class="menu" id="products">
    <h2>Our Best Sellers</h2>
    <div class="grid">
        <?php foreach($products as $p): ?>
        <div class="card">
            <div class="card-img">
                <img src="images/<?= $p['gambar']; ?>" alt="<?= $p['nama']; ?>">
            </div>
            <div class="card-body">
                <h3><?= $p['nama']; ?></h3>
                <p><?= $p['harga']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="booking">
    <div class="booking-container">
        <h2>Konsultasi Kulit Gratis</h2>
        <p>Dapatkan saran produk yang tepat untuk jenis kulit Anda.</p>
        <form class="booking-form">
            <input type="text" placeholder="Nama Lengkap" required>
            <input type="email" placeholder="Email" required>
            <input type="date" required>
            <button type="submit">Daftar Sekarang</button>
        </form>
    </div>
</section>