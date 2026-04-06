<?php
session_start();

$chars = 'ABCDEFGHJKMNOPQRSTUVWXYZabcdefghjkmnopqrstuvwxyz';
$captcha = substr(str_shuffle($chars),0,4);

$_SESSION['captcha'] = $captcha;

header('Content-type:image/png');

$image = imagecreate(120,40);
$bg = imagecolorallocate($image,255,255,255);
$textcolor = imagecolorallocate($image,0,0,0);

imagestring($image,5,35,10,$captcha,$textcolor);

imagepng($image);
imagedestroy($image);
?>