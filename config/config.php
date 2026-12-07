
<?php

define('NEWS_API_KEY', '0e023f0cf4ac424e9624fa8dfd2ce73a');

function http_request_get($url) {

    // Membuat koneksi cURL
    $ch = curl_init();

    // Mengatur URL API
    curl_setopt($ch, CURLOPT_URL, $url);

    // Mengembalikan hasil request
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Mengatur User-Agent
    curl_setopt(
        $ch,
        CURLOPT_USERAGENT,
        'BeritaIndonesiaRESTClient/1.0'
    );

    // Mengatur timeout
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    // Menjalankan request
    $output = curl_exec($ch);

    // Memeriksa error cURL
    if ($output === false) {
        $error = curl_error($ch);
        curl_close($ch);
        die("Error cURL: " . htmlspecialchars($error));
    }

    // Mengambil status HTTP
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    // Memeriksa respons API
    if ($httpCode !== 200) {
        die(
            "HTTP Error: " . $httpCode .
            "<br>Respons API: " .
            htmlspecialchars($output)
        );
    }

    return $output;
}

?>
