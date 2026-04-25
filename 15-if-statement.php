<?php

$name = "echa";
$grade = 80;
$standar = 85;
$remidial = 60;

if($grade > $standar){
    echo "Lulus";
}elseif($remidial > $standar){
    echo "Lulus jalur remidial";
}else{
    echo "Tidak lulus";
}
