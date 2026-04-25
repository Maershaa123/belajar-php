<?php
$buah = ["Apel", "Mangga", "Jeruk", "Pisang"];

echo "Daftar Buah:" . PHP_EOL;
foreach ($buah as $index => $namaBuah) {
    
    echo ($index + 1) . ". Nama Buah: $namaBuah" . PHP_EOL;
}