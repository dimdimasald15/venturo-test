<?php
if (!function_exists('format_uang')) {
    function format_uang($string){
        $inputNumber = $string;

        $formattedNumber = number_format($inputNumber); // Dua angka desimal, titik sebagai pemisah desimal, koma sebagai pemisah ribuan
        
        return $formattedNumber;
    }
}

if (!function_exists('format_bulan')) {
    function format_bulan($string)
    {
      switch ($string) {
        case $string == 1:
          $bulan = "Jan";
          break;
        case $string == 2:
          $bulan = "Feb";
          break;
        case $string == 3:
          $bulan = "Mar";
          break;
        case $string == 4:
          $bulan = "Apr";
          break;
        case $string == 5:
          $bulan = "Mei";
          break;
        case $string == 6:
          $bulan = "Jun";
          break;
        case $string == 7:
          $bulan = "Jul";
          break;
        case $string == 8:
          $bulan = "Agt";
          break;
        case $string == 9:
          $bulan = "Sept";
          break;
        case $string == 10:
          $bulan = "Okt";
          break;
        case $string == 11:
          $bulan = "Nov";
          break;
        case $string == 12:
          $bulan = "Des";
          break;
        default:
          return false;
      }
  
      return $bulan;
    }
  }