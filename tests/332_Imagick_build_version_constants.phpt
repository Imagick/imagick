--TEST--
Test constants for enum values added in ImageMagick build releases
--SKIPIF--
<?php require_once(dirname(__FILE__) . '/skipif.inc'); ?>
--FILE--
<?php

// ImageMagick adds enum values in build releases (e.g. 7.1.1-44), so the
// constants for them have to be available when Imagick is compiled with
// that or later version. The key of the inner array is the major version.
$constants = array(
    'ALPHACHANNEL_OFF_IF_OPAQUE' => array(7 => '7.1.1-26'),
    'COLORSPACE_CAT02LMS' => array(7 => '7.1.1-44'),
    'COLORSPACE_OKLAB' => array(7 => '7.1.1-9'),
    'COLORSPACE_OKLCH' => array(7 => '7.1.1-9'),
    'COMPRESSION_BC5' => array(7 => '7.1.0-62'),
    'COMPRESSION_BC7' => array(7 => '7.1.0-13'),
    'COMPRESSION_LERC' => array(7 => '7.1.1-16'),
    'DIRECTION_TOP_TO_BOTTOM' => array(7 => '7.1.1-14'),
    'FILTER_MAGIC_KERNEL_SHARP_2013' => array(7 => '7.1.1-40'),
    'FILTER_MAGIC_KERNEL_SHARP_2021' => array(7 => '7.1.1-40'),
    'METRIC_PHASE_CORRELATION_ERROR' => array(7 => '7.1.1-44'),
    'METRIC_PIXEL_DIFFERENCE_COUNT_ERROR' => array(6 => '6.9.13-45', 7 => '7.1.2-20'),
    'METRIC_PRODUCT_CORRELATION_ERROR' => array(7 => '7.1.1-44'),
);

// The version that Imagick was compiled with is available only in the info.
ob_start();
$extension = new ReflectionExtension('imagick');
$extension->info();
$info = ob_get_clean();

if (!preg_match('/compiled with ImageMagick version\D+(\d+)\.(\d+)\.(\d+)-(\d+)/', $info, $matches)) {
    die("Failed to find the ImageMagick version that Imagick was compiled with.\n");
}

$major = (int) $matches[1];
$compiledVersion = "$matches[1].$matches[2].$matches[3].$matches[4]";

foreach ($constants as $name => $versions) {
    $expected = isset($versions[$major]) &&
        version_compare($compiledVersion, str_replace('-', '.', $versions[$major]), '>=');

    if (defined("Imagick::$name") !== $expected) {
        printf(
            "Imagick::%s should %s for ImageMagick %s.\n",
            $name,
            $expected ? "be defined" : "not be defined",
            $compiledVersion
        );
    }
}

echo "Ok";

?>
--EXPECT--
Ok
