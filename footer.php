<?php

?>
</div>
<script>
<?php if (isset($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
Swal.fire({
    icon: <?= json_encode($f['tipe']) ?>,
    title: <?= json_encode($f['tipe'] === 'success' ? 'Berhasil' : 'Gagal') ?>,
    text: <?= json_encode($f['pesan']) ?>
});
<?php endif; ?>
<?php if (!empty($swal_error)): ?>
Swal.fire({
    icon: 'error',
    title: 'Validasi Gagal',
    html: <?= json_encode(implode('<br>', array_map('e', $swal_error))) ?>
});
<?php endif; ?>
</script>
</body>
</html>
