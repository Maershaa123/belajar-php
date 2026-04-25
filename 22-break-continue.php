<?php

for ($i = 1; $i <= 10; $i++) {
    // Continue: Lewati angka 5
    if ($i == 5) {
        continue; 
    }

    if ($i == 9) {
        break;
    }

    echo "Nomor urut: $i" . PHP_EOL;
}