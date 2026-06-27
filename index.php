<?php
require_once 'includes/db.php';

// Memastikan tabel testimonials ada (Auto-create jika belum ada)
$conn->query("CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    rating INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Menangani form submit ulasan baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $name = $_POST['name'];
    $rating = intval($_POST['rating']);
    $comment = $_POST['comment'];
    
    $stmt = $conn->prepare("INSERT INTO testimonials (name, rating, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $name, $rating, $comment);
    if ($stmt->execute()) {
        $review_success = "Terima kasih! Ulasan Anda berhasil dikirim.";
    }
}

include 'includes/header.php';
?>

<!-- 1. SLIDER PROMO SECTION -->
<section class="slider-container">
    <div class="slide active" style="background-image: url('assets/images/promo_1.png');">
        <div class="slide-content">
            <h2>Promo Akhir Tahun!</h2>
            <p>Diskon hingga 50% untuk produk laptop dan PC gaming.</p>
            <a href="#products" class="btn">Lihat Promo</a>
        </div>
    </div>
    <div class="slide" style="background-image: url('assets/images/promo_2.png');">
        <div class="slide-content">
            <h2>Rilis Terbaru iPhone</h2>
            <p>Dapatkan smartphone paling mutakhir dengan garansi resmi 2 tahun.</p>
            <a href="#products" class="btn">Beli Sekarang</a>
        </div>
    </div>
    <div class="slide" style="background-image: url('assets/images/promo_3.png');">
        <div class="slide-content">
            <h2>Lengkapi Aksesoris Anda</h2>
            <p>Headset, Mouse, dan Keyboard premium untuk produktivitas maksimal.</p>
            <a href="#products" class="btn">Jelajahi Aksesoris</a>
        </div>
    </div>
    
    <button class="slider-btn prev-btn" onclick="moveSlide(-1)">❮</button>
    <button class="slider-btn next-btn" onclick="moveSlide(1)">❯</button>
    
    <div class="slider-dots">
        <span class="dot active" onclick="currentSlide(0)"></span>
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
    </div>
</section>

<script>
    let slideIndex = 0;
    let slides = document.getElementsByClassName("slide");
    let dots = document.getElementsByClassName("dot");
    let timer;

    function showSlides(n) {
        if (n >= slides.length) slideIndex = 0;
        if (n < 0) slideIndex = slides.length - 1;
        
        for (let i = 0; i < slides.length; i++) {
            slides[i].classList.remove("active");
            dots[i].classList.remove("active");
        }
        
        slides[slideIndex].classList.add("active");
        dots[slideIndex].classList.add("active");
    }

    function moveSlide(n) {
        clearInterval(timer);
        slideIndex += n;
        showSlides(slideIndex);
        startTimer();
    }

    function currentSlide(n) {
        clearInterval(timer);
        slideIndex = n;
        showSlides(slideIndex);
        startTimer();
    }

    function startTimer() {
        timer = setInterval(function() {
            slideIndex++;
            showSlides(slideIndex);
        }, 5000); // Ganti slide setiap 5 detik
    }

    // Inisialisasi awal
    startTimer();
</script>

<!-- 2. FEATURES SECTION -->
<section class="features">
    <div class="container">
        <h2 class="section-title">Mengapa Memilih LgwnStore?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3>100% Original</h3>
                <p>Semua produk yang kami jual dijamin keasliannya dengan garansi resmi dari pabrik.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Pengiriman Kilat</h3>
                <p>Pesanan Anda diproses di hari yang sama dengan opsi pengiriman instan ke seluruh Indonesia.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Harga Termurah</h3>
                <p>Kami menawarkan harga paling kompetitif dengan berbagai promo diskon menarik setiap harinya.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎧</div>
                <h3>Layanan 24/7</h3>
                <p>Tim dukungan pelanggan kami siap membantu Anda kapan saja untuk pengalaman belanja terbaik.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3. FEATURED PRODUCTS SECTION -->
<section id="products" class="products-section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 class="section-title" style="margin-bottom: 0;">Produk Pilihan Kami</h2>
            <div class="product-slider-controls">
                <button onclick="scrollProductSlider(-1)" class="slider-ctrl-btn">❮</button>
                <button onclick="scrollProductSlider(1)" class="slider-ctrl-btn">❯</button>
            </div>
        </div>
        
        <div class="product-slider-wrapper" id="featured-slider">
            <?php
            // Mengambil 8 produk terbaru untuk slider
            $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 8";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="product-card">';
                    
                    // Tombol Wishlist
                    $is_wished = in_array($row['id'], $user_wishlist) ? 'active' : '';
                    echo '<button class="wishlist-btn ' . $is_wished . '" onclick="toggleWishlist(' . $row['id'] . ', this)" title="Tambahkan ke Wishlist">❤</button>';

                    if (!empty($row['image'])) {
                        echo '<img src="assets/images/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
                    } else {
                        echo '<img src="assets/images/placeholder.jpg" alt="No Image">';
                    }
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p class="price">Rp ' . number_format($row['price'], 0, ',', '.') . '</p>';
                    echo '<a href="product.php?id=' . $row['id'] . '" class="btn">Lihat Detail</a>';
                    echo '</div>';
                }
            } else {
                echo '<p style="grid-column: 1 / -1; text-align: center;">Belum ada produk yang tersedia.</p>';
            }
            ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="all_products.php" class="btn" style="background: transparent; border: 2px solid var(--primary-color); color: var(--primary-color);">Lihat Semua Produk</a>
        </div>
    </div>
</section>

<script>
function scrollProductSlider(direction) {
    const slider = document.getElementById('featured-slider');
    const scrollAmount = 300; // Jarak gulir per klik
    slider.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}
</script>

<!-- 4. TESTIMONIALS SECTION -->
<section class="testimonials">
    <div class="container">
        <h2 class="section-title">Apa Kata Mereka?</h2>
        
        <div class="testimonial-grid">
            <?php
            $reviews = $conn->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 3");
            if ($reviews && $reviews->num_rows > 0) {
                while($rev = $reviews->fetch_assoc()) {
                    $stars = str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']);
                    echo '<div class="testi-card">';
                    echo '<div class="stars">' . $stars . '</div>';
                    echo '<p>"' . htmlspecialchars($rev['comment']) . '"</p>';
                    echo '<div class="author">- ' . htmlspecialchars($rev['name']) . '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p style="grid-column: 1 / -1; text-align: center; color: #94a3b8;">Belum ada ulasan. Jadilah yang pertama memberikan ulasan!</p>';
            }
            ?>
        </div>

        <div class="review-form-container">
            <h3 style="text-align: center; margin-bottom: 20px;">Berikan Ulasan Anda</h3>
            <?php if(isset($review_success)) echo "<p style='color: #34d399; text-align: center; margin-bottom: 15px;'>$review_success</p>"; ?>
            <form action="index.php" method="POST">
                <div class="form-group">
                    <label>Nama Anda</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso">
                </div>
                <div class="form-group">
                    <label>Penilaian (Bintang)</label>
                    <select name="rating" required>
                        <option value="5">5 Bintang - Sangat Bagus!</option>
                        <option value="4">4 Bintang - Bagus</option>
                        <option value="3">3 Bintang - Lumayan</option>
                        <option value="2">2 Bintang - Kurang</option>
                        <option value="1">1 Bintang - Sangat Buruk</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Komentar</label>
                    <textarea name="comment" rows="3" required placeholder="Bagaimana pengalaman Anda berbelanja di sini?"></textarea>
                </div>
                <button type="submit" name="submit_review" class="btn" style="width: 100%;">Kirim Ulasan</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
