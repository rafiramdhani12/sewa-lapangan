</div><!-- end container -->

<footer class="bg-success text-white text-center py-3 mt-5">
    <small>&copy; <?= date('Y') ?> FutsalApp — Sistem Penyewaan Lapangan Futsal</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss flash messages setelah 4 detik
    setTimeout(() => {
        document.querySelectorAll('.flash-msg').forEach(el => {
            const alert = bootstrap.Alert.getOrCreateInstance(el);
            alert.close();
        });
    }, 4000);
</script>
</body>
</html>
