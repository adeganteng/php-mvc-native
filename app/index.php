<?php
// Setiap file PHP WAJIB dibuka dengan tag <?php
// Ini memberitahu server : "Hey, mulai dari sini adalah kode PHP, bukan HTML biasa!"


//! Debugging 101: echo vs console.log
// echo: merupakan sebuah fungsi untuk menampilkan output ke browser (bukan console)
// Mirip res.send() di express.js, tetapi langsung tampil tanpa perlu response object
echo "Hello from PHP MVC!";

// Karena output PHP langsung jadi HTML di browser Kita bisa juga sisipkan tag HTML
echo "<br>";
//  <br > adalah HTML line break


//! SUPERGLOBALS : The $_SERVER Array
// $_SERVER adalah array global yang otomatis tersedia di PHP
// Ini mirip dengan req object di express, tapi bentuknya array asosiatif(key-value pairs)
// PENTING : Setiap variable di PHP harus diawali dengan tand "$"

echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
// $_SERVER['REQUEST_METHOD'] berisi: GET POST PUT DELETE dll
// mirip req.method di express.js

// Operator (.) untuk menggabungkan string (concatenation)
// DI JS pakainya (+)
//* Contoh perbandingan
// JS: "Hello " + "World" => "Hello World"
// PHP: "Hello " . "World" => "Hello World"

echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
// $_SERVER['REQUEST_URI'] berisi: path URL yang diminta user
// Contoh: /about, /contact, /products?id=5 dll
// Mirip req.url atau req.path di Express


//! VAR_DUMP: console.log versi PHP
// var_dump()  menampilkan isi variabel beserta  TIPE DATAnya
//  Ini lebih detail daripada console.log karene PHP adalah "loosely typed"
//  Output var_dump menunjukan
// - Tipe data (string, integer, array, object )
// - Panjang data (untuk string dan array)
// - Isi data secar nusted (untuk array dan object)
var_dump($_SERVER);
// Contoh output:
// array(40) {
//   ["REQUEST_METHOD"]=> string(3) "GET"
//   ["REQUEST_URI"]=> string(1) "/"
//   ...
// }


//! Cara Testingnya
//  "php -S localhost:8000 -t public" jalankan di terminal pada folder project
// Penjelasan:
//  php -S : Strat built-in PHP serever (mirip dengan npm dev)
// localhost:8000 Host dan port mirip konfigurasi di express.js
//  - public : Document root folder (semua file di public / bisa langsung diakses browser)
//  Setelah menjalankan kode tersebut di terminal bisa langsung buka "http://localhost:8000" di browser