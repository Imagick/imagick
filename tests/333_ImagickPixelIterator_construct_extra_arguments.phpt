--TEST--
Test ImagickPixelIterator, construct with extra arguments
--SKIPIF--
<?php
require_once(dirname(__FILE__) . '/skipif.inc');
?>
--FILE--
<?php

$imagick = new Imagick();
$imagick->newImage(1, 1, 'red');

try {
    @new ImagickPixelIterator($imagick, 1, 2, 3, 4);
    // PHP < 8 only emits a warning
    echo PHP_VERSION_ID < 80000 ? "Ok" : "No error";
} catch (ArgumentCountError $e) {
    echo "Ok";
}
?>
--EXPECT--
Ok
