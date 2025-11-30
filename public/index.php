<?php
// Setiap file PHP WAJIB dibuka dengan tag <?php
// Ini memberitahu server : "Hey, mulai dari sini adalah kode PHP, bukan HTML biasa!"


//! Custom Debuging Function

// function: keyword untuk membuat fungsi(mirip function di js)
// dd: singkatan dari Dump and Die (Laravel Convention)
// Parameter $data: data apapun yang mau kita debug
function dd($data)
{
    // <pre> tag : Membuat output tetap rapi (preserve formatting)
    // tanpa <pre>,array/object akan tampil berantakan dalam 1 baris
    echo "<pre>";

    // var_dump: Tampilakan isi variabel dengan detail tipe data;
    var_dump($data);

    echo "</pre>";

    // die(): STOP eksekusi PHP di titik ini
    // Mirip dengan throw new Error() di JS tapi tanpa error message
    // setelah die() dipanggil, semua code dibawahnya tidak akan di eksekusi
    // Berguna untuk debugging: "freeze" di titik tertentu
    die();
}


//! Test Data

// Array di PHP pakai square brackets juga, mirip JS
// Tapi di PHP ini adalah "Associative Array" (key-value pairs)
// Mirip Object di JS
$testData = [
    // Syntax: "key" => "value"
    //  => disebut dengan double arrow atau fat arrow
    // Mirip colon (:) di object JS

    "name" => "Budi", // String value
    'age' => 25, // Integer value
    'skills' => [ // Nested array
        'PHP',
        'JavaScript',
        "React"
    ]
];

// Perbandingan dengan JavaScript:
// const testData = {
//     name: 'Budi',
//     age: 25,
//     skills: ['PHP', 'JavaScript', 'React']
// };

// UNCOMMENT baris di bawah untuk test dd() function:
// dd($testData);
// ☝️ Jika di-uncomment, browser akan "freeze" di sini
//    dan menampilkan struktur $testData dengan detail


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
