--TEST--
Test PECL bug #20636
--SKIPIF--
<?php

$imageMagickRequiredVersion=0x680;

require_once(dirname(__FILE__) . '/skipif.inc'); 

checkClassMethods('Imagick', array('roundCorners'));

?>
--FILE--
<?php
// This test fails to work as expected on 32bit Ubuntu. Instead of the
// image being created and then roundCorners failing, instead the image
// fails to be created with the error message "unable to acquire cache 
// view `No such file or directory' @ 
// fatal/cache-view.c/AcquireAuthenticCacheView/121"
//
// ImageMagick 7.1.2-37 and later do not allow creating a zero size image
// at all, so there it is newImage that throws the exception.

$image = new Imagick();

try {
    $image->newImage(0, 0, '#dddddd', 'png' );
    $image->roundCorners(5, 5);
    echo "fail\n";
} catch (ImagickException $e) {
    echo "success\n";
}

?>
--EXPECTF--
success
