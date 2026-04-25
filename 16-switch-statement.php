<?php

$nilaiMahasiswa ="A";

switch ($nilaiMahasiswa) {
    case "A":
        echo "Nilai anda sangat Baik";
        break;
    case "B":
        echo "Nilai anda baik";
        break;
    case "c":
        echo "Nilai anda cukup";
        break;
    case "D":
        echo "Nilai anda Kurang";
        break;
    default:
         echo "Nilai tidak valid";
}