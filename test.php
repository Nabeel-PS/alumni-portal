<?php
$img = public_path('test.jpg');
$img_r = imagecreatefromjpeg($img);
var_dump($img_r);
