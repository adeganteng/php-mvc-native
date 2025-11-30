<?php
// Setiap file PHP WAJIB dibuka dengan tag <?php
// Ini memberitahu server : "Hey, mulai dari sini adalah kode PHP, bukan HTML biasa!"


//! Debugging 101: echo vs console.log
// echo: merupakan sebuah fungsi untuk menampilkan output ke browser (bukan console)
// Mirip res.send() di express.js, tetapi langsung tampil tanpa perlu response object
echo "Hello from PHP MVC!";
echo "<hr>";
echo "<br>";

// Karena output PHP langsung jadi HTML di browser Kita bisa juga sisipkan tag HTML
// echo "<br>";
//  <br > adalah HTML line break


//! SUPERGLOBALS : The $_SERVER Array
// $_SERVER adalah array global yang otomatis tersedia di PHP
// Ini mirip dengan req object di express, tapi bentuknya array asosiatif(key-value pairs)
// PENTING : Setiap variable di PHP harus diawali dengan tand "$"

// echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
// $_SERVER['REQUEST_METHOD'] berisi: GET POST PUT DELETE dll
// mirip req.method di express.js

// Operator (.) untuk menggabungkan string (concatenation)
// DI JS pakainya (+)
//* Contoh perbandingan
// JS: "Hello " + "World" => "Hello World"
// PHP: "Hello " . "World" => "Hello World"

// echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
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
// var_dump($_SERVER);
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


//! Routing Basics

// parse_url(): Fungsi untuk memecah url menjadi bagian-bagian
// parameter 1: url yang mau di parse (dari $_SERVER['REQUEST_URI'])
// parameter 2: PHP_URL_PATH (konstanta PHP untuk ambil bagian "path" saja)

// Contoh:
// URL: /about?category=tech&page=2
// parse_url(..., PHP_URL_PATH) -> "/about (tanpa query string)

// Kenapa perlu ini?
// karena $_SERVER['REQUEST_URI'] bisa mengandung query string (?name=value)
// Kita mau routing hanya berdasarkan path nya saja
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Ambil HTTP method (GET, POST, UPDATE, DELETE dll)
// Di express ini mirip dengan req.method
$method = $_SERVER['REQUEST_METHOD'];


//! IF ELSE Routing (Manual Routing)

// Kondisi: Jika URI adalah "/" dan method adalah GET
if ($uri === '/' && $method === 'GET') {
    //  === adalah strict comparison (cek nilai dan tipe data harus sama)
    // Mirip === di javascript
    // jangan pakai == (double equals) karena bisa false positive
    // Contoh "5" == 5 -> true (salah!)
    // Contoh "5" === 5 -> false (benar, karena beda tipe data)

    echo "Home Page";
} elseif ($uri === "/about" && $method === "GET") {
    // elseif: gabungan else dan if (hemat 1 baris)
    // Di Js: else if (dengan spasi)
    // Di PHP: elseif (tanpa spasi, tapi "else if" juga valid)

    echo "About Page";
} elseif ($uri === "/contact" && $method === "GET") {
    echo "Contact Page";
} else {
    // Jika tidak ada route yang cocok ->404 Not Found

    // http_response_code(): set HTTP status code
    // Mirip res.status(404) di express.js
    // default-nya 200 (OK), kita ovveride jadi 404 (Not Found)
    http_response_code(404);
    echo "404 - Page Not Found";
}


//! Debug Output

// <hr> adalah HTML horizontal line (garis pemisah)
echo "<hr>";

echo "Debug Info:<br>";

//* String interpolation di PHP
// Cara 1: Concatenation dengan titik (.)
echo "URI: " . $uri . "<br>";

// Cara 2: Double quotes langsung embed variable
// PENTING: Single quotes (' ') tidak bisa interpolasi!
echo "URI: $uri <br>";
// echo 'URI: $uri <br>'; // Akan tampil literal $uri tanpa nilai variable
