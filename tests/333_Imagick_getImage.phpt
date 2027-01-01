--TEST--
Imagick::getImage returns an independent copy of the current frame
--SKIPIF--
<?php require_once(dirname(__FILE__) . '/skipif.inc'); ?>
--FILE--
<?php
$images = new Imagick();
$images->newImage(3, 2, 'red');
$images->newImage(5, 4, 'blue');
$images->setIteratorIndex(1);
$frame = $images->getImage();
var_dump($frame->getNumberImages(), $frame->getImageWidth());
$frame->setImageDelay(25);
var_dump($images->getImageDelay());
$images->clear();
var_dump($frame->getImageDelay(), $frame->getImageHeight());
?>
--EXPECT--
int(1)
int(5)
int(0)
int(25)
int(4)
