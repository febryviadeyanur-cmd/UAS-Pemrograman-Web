<?php defined("APP_RUN") || exit("Akses langsung tidak diizinkan."); ?>
<!-- template/footer.php -->
</main>
</div>
<footer><p>Praktikum Pemrograman Web &mdash; PHP OOP dan Framework Modular</p></footer>
<script>
// Konfirmasi sebelum menghapus
document.querySelectorAll("form[data-confirm]").forEach(function (f) {
    f.addEventListener("submit", function (e) {
        if (!confirm(f.dataset.confirm)) e.preventDefault();
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>