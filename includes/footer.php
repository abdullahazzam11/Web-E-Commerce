    </main>
    <footer>
        <div class="container">
            <p>&copy; 2026 LgwnStore. Semua Hak Cipta Dilindungi.</p>
        </div>
    </footer>
    <script src="assets/js/main.js"></script>

    <script>
    function toggleWishlist(productId, btnElement) {
        // Cek apakah user sudah login (dengan mencoba panggil AJAX)
        fetch('wishlist_action.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + productId
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'added') {
                btnElement.classList.add('active');
                // Optional: Tampilkan notifikasi (Toast)
            } else if (data.status === 'removed') {
                btnElement.classList.remove('active');
            } else if (data.status === 'error') {
                alert(data.message);
                if(data.message.includes('login')) {
                    window.location.href = 'login.php';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    </script>
</body>
</html>
