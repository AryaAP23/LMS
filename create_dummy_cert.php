<?php
$dir = __DIR__ . '/storage/app/private/materi/Sertifikat';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

function createDummyImage($path) {
    $img = imagecreatetruecolor(3500, 2500);
    $bg = imagecolorallocate($img, 255, 255, 255);
    imagefill($img, 0, 0, $bg);
    $text_color = imagecolorallocate($img, 0, 0, 0);
    imagestring($img, 5, 50, 50, "Dummy Master Certificate", $text_color);
    imagepng($img, $path);
    imagedestroy($img);
    echo "Created: $path\n";
}

createDummyImage($dir . '/Master_Sertifikat_Depan.png');
createDummyImage($dir . '/Master_Sertifikat_Belakang.png');
