<?php
$target = dirname(__DIR__) . '/storage/app/public';
$link   = __DIR__ . '/storage';

if (file_exists($link)) {
    echo "Symlink sudah ada.";
} else {
    symlink($target, $link);
    echo "Symlink berhasil dibuat!";
}
