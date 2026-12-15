<?php
// phpMyAdmin ilə quraşdırma: bu faylın adını config.php edin və baza məlumatlarını yazın.
// (install/ sihirbazından istifadə etsəniz, config.php avtomatik yaranır.)
return array (
  'db' =>
  array (
    'driver' => 'mysql',
    'host' => 'localhost',
    'port' => 3306,
    'name' => 'BAZA_ADI',
    'user' => 'BAZA_ISTIFADECISI',
    'pass' => 'BAZA_SIFRESI',
  ),
  'base_path' => '',          // sayt alt qovluqdadırsa, məs. '/azltk'
  'site_host' => '',
  'timezone' => 'Asia/Baku',
  'debug' => false,
  'upload_max_mb' => 30,
);
