<?php
session_start();

// 1. Teks random (Hilangkan karakter yang membingungkan seperti '0','o','1','l')
$characters = '23456789abcdefghjkmnpqrstuvwxyz';
$captcha_code = '';
for ($i = 0; $i < 4; $i++) {
    $captcha_code .= $characters[rand(0, strlen($characters) - 1)];
}
$_SESSION['captcha_session'] = $captcha_code;

// 2. Buat kanvas lebih besar sedikit agar tidak sesak
$width = 130;
$height = 45;
$image = imagecreate($width, $height);

// 3. Pengaturan Warna
$bg_color = imagecolorallocate($image, 235, 235, 235); // Abu-abu sangat muda (lebih bersih)
$noise_color = imagecolorallocate($image, 200, 200, 200); // Bercak samar

// Warna garis pengganggu (Tipis saja agar tidak menutupi huruf)
$line_colors = [
    imagecolorallocate($image, 100, 150, 100), // Hijau pudar
    imagecolorallocate($image, 150, 100, 150), // Ungu pudar
    imagecolorallocate($image, 180, 100, 100)  // Merah pudar
];

// 4. Noise Background (Dikurangi agar tidak kotor)
for($i=0; $i<150; $i++) {
    imagesetpixel($image, rand(0,$width), rand(0,$height), $noise_color);
}

// 5. Garis Pengganggu (Dibuat lebih sedikit & tipis)
for($i=0; $i<3; $i++) {
    imageline($image, rand(0,20), rand(0,$height), rand($width-20,$width), rand(0,$height), $line_colors[$i]);
}

// 6. Menulis Teks (Dibuat DOUBLE agar terlihat TEBAL/BOLD)
$text_colors = [
    imagecolorallocate($image, 180, 140, 0), // Kuning Kecokelatan
    imagecolorallocate($image, 0, 120, 0),   // Hijau Tua
    imagecolorallocate($image, 140, 0, 40),  // Merah Maron
    imagecolorallocate($image, 100, 100, 0)  // Zaitun
];

for ($i = 0; $i < strlen($captcha_code); $i++) {
    $x = 20 + ($i * 25);
    $y = 12;
    $color = $text_colors[$i % 4];
    
    // Trik membuat teks tebal tanpa font eksternal: tulis 2 kali dengan geser 1 pixel
    imagestring($image, 5, $x, $y, $captcha_code[$i], $color);
    imagestring($image, 5, $x + 1, $y, $captcha_code[$i], $color); 
}

header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>