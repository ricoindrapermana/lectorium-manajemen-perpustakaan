<?php
function aktif($file) {
    return basename($_SERVER['PHP_SELF']) == $file ? 'active' : '';
}

function aktifGrup($files) {
    return in_array(basename($_SERVER['PHP_SELF']), $files) ? 'active' : '';
}

function badgeStatus($status) {
    if ($status == 'Dipinjam') {
        return '<span class="badge badge-warning">Dipinjam</span>';
    }
    return '<span class="badge badge-success">Dikembalikan</span>';
}
?>
