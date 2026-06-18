<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$nama = $input['nama'] ?? '';
$kabupaten = $input['kabupaten'] ?? '';
$deskripsi = $input['deskripsi'] ?? '';
$kategori = $input['kategori'] ?? '';

$api_key = '';

$prompt = "Kamu adalah penulis perjalanan yang mencintai budaya lokal Indonesia. Tuliskan narasi singkat yang hidup dan menarik (3 paragraf) tentang destinasi wisata berikut:

Nama: $nama
Lokasi: $kabupaten, Aceh
Kategori: $kategori
Deskripsi: $deskripsi

Tuliskan dengan gaya bercerita yang hangat seolah berbisik kepada teman tentang tempat tersembunyi yang indah ini. Angkat nilai budaya, sejarah, atau keunikan alamnya. Gunakan bahasa Indonesia yang indah tapi mudah dipahami. Jangan gunakan bullet point.";

$data = [
    'model' => 'llama-3.1-8b-instant',
    'messages' => [
        ['role' => 'user', 'content' => $prompt]
    ],
    'temperature' => 0.8,
    'max_tokens' => 600
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.groq.com/openai/v1/chat/completions");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $api_key
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if(isset($result['choices'][0]['message']['content'])) {
    $cerita = $result['choices'][0]['message']['content'];
    echo json_encode(['cerita' => $cerita]);
} else {
    echo json_encode(['cerita' => 'Tempat ini menyimpan keindahan yang menunggu untuk diceritakan. Kunjungi langsung dan rasakan sendiri pesonanya!']);
}
?>