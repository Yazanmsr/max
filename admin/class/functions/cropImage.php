<?php

$size = getimagesize($source);
$w = $size[0];
$h = $size[1];
$ratio = $size[0] / $size[1]; // width/height
if ($ratio > 1) {
    $nw = $maxDim;
    $nh = $maxDim / $ratio;
} else {
    $nw = $maxDim * $ratio;
    $nh = $maxDim;
}
$stype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
switch ($stype) {
    case 'gif':
        $simg = imagecreatefromgif($source);
        break;
    case 'jpg':
        $simg = imagecreatefromjpeg($source);
        break;
    case 'jpeg':
        $simg = imagecreatefromjpeg($source);
        break;
    case 'png':
        $simg = imagecreatefrompng($source);
        break;
}

$dimg = imagecreatetruecolor($nw, $nh);
switch ($stype) {
  case 'gif':
        imagealphablending($dimg, false);
        imagesavealpha($dimg, true);
        $background = imagecolorexact($dimg, 255, 255, 255);
        imagecolortransparent($dimg, $background);
        break;
    case 'png':
        imagealphablending($dimg, false);
        imagesavealpha($dimg, true);
        $background = imagecolorexact($dimg, 255, 255, 255);
        imagecolortransparent($dimg, $background);
        break;
}
// end changes

$wm = $w / $nw;
$hm = $h / $nh;
$h_height = $nh / 2;
$w_height = $nw / 2;

if ($w > $h) {
    $adjusted_width = $w / $hm;
    $half_width = $adjusted_width / 2;
    $int_width = $half_width - $w_height;
    imagecopyresampled($dimg, $simg, -$int_width, 0, 0, 0, $adjusted_width, $nh, $w, $h);
} elseif (($w < $h) || ($w == $h)) {
    $adjusted_height = $h / $wm;
    $half_height = $adjusted_height / 2;
    $int_height = $half_height - $h_height;

    imagecopyresampled($dimg, $simg, 0, -$int_height, 0, 0, $nw, $adjusted_height, $w, $h);
} else {
    imagecopyresampled($dimg, $simg, 0, 0, 0, 0, $nw, $nh, $w, $h);
}
if ($stype == 'gif') {
    imagegif($dimg, $dest);
} elseif ($stype == 'png') {
    imagepng($dimg, $dest);
} else {
    imagejpeg($dimg, $dest, 60);
}
imagedestroy($dimg);
?>