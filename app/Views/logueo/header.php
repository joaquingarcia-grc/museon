<!DOCTYPE html>
<html lang='es'>
<head>
    <!-- Configuración básica -->
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <!-- Título -->
    <title><?php echo $titulo; ?></title>
    <!-- Bootstrap CSS (local) -->
    <link href='<?php echo base_url();?>vendor/archivos_locales/bootstrap-5.3.9-dist/css/bootstrap.min.css' rel='stylesheet'>
    <!-- Bootstrap Icons (local) -->
    <link rel='stylesheet' href='<?php echo base_url();?>vendor/archivos_locales/bootstrap-icons-1.13.1/bootstrap-icons.min.css'>
    <!-- Fuentes (siguen desde Google Fonts, ver nota abajo) -->
    <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
    <link href='https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap' rel='stylesheet'>
    <!-- CSS propio -->
    <link rel='stylesheet' href='<?php echo base_url();?>vendor/css/loguincss/login-page.css?v=<?php echo filemtime(FCPATH . 'vendor/css/loguincss/login-page.css'); ?>'>
    <link rel='stylesheet' href='<?php echo base_url();?>vendor/css/loguincss/loguin.nuevo.css'>
    <link rel='stylesheet' href='<?php echo base_url();?>vendor/css/cssproyecto/toatscss.css'>
    <!-- Icono de la pagina -->
    <link rel='shortcut icon' href='<?php echo base_url();?>imagenes/favicon/favicon.ico' type='image/x-icon'>
</head>
<body class='login-page'>