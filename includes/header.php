<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta Tags -->
    <title><?= isset($title) ? $title . ' - SeLangkah' : 'SeLangkah - Wisata Hidden Gem Indonesia' ?></title>
    <meta name="description" content="<?= isset($meta_desc) ? $meta_desc : 'SeLangkah membantu kamu menemukan destinasi wisata tersembunyi di Indonesia yang belum banyak diketahui orang.' ?>">
    <meta name="keywords" content="<?= isset($meta_keywords) ? $meta_keywords : 'wisata tersembunyi, hidden gem, wisata Aceh, destinasi wisata, SeLangkah' ?>">
    <meta name="author" content="SeLangkah">
    <meta name="robots" content="index, follow">

    <!-- Open Graph (buat tampilan bagus waktu dibagikan ke medsos) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SeLangkah">
    <meta property="og:title" content="<?= isset($title) ? $title . ' - SeLangkah' : 'SeLangkah - Wisata Hidden Gem Indonesia' ?>">
    <meta property="og:description" content="<?= isset($meta_desc) ? $meta_desc : 'Temukan destinasi wisata tersembunyi Indonesia dalam satu langkah.' ?>">
    <meta property="og:image" content="<?= isset($meta_image) ? $meta_image : '/selangkah/assets/img/placeholder.jpg' ?>">
    <meta property="og:url" content="<?= 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= isset($title) ? $title . ' - SeLangkah' : 'SeLangkah' ?>">
    <meta name="twitter:description" content="<?= isset($meta_desc) ? $meta_desc : 'Temukan hidden gem wisata Indonesia.' ?>">
    <meta name="twitter:image" content="<?= isset($meta_image) ? $meta_image : '/selangkah/assets/img/placeholder.jpg' ?>">

    <!-- Canonical URL (hindari duplikat konten) -->
    <link rel="canonical" href="<?= 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/selangkah/assets/css/style.css" rel="stylesheet">
</head>
<body>