<?php
session_start(); //instalasi session
//ambil notifikasi jika ada, kemudian hapus dari sesi
$notification = $_SESSION['notification'] ?? null;
if ($notification) {
  unset($_SESSION['notification']);
}
?>
<?php
/*
jika user sudah login sesuai dengan username atau role
maka akan diarahkan ke URL: dashboard.php
*/

if (isset($_SESSION["username"]) || isset($_SESSION["role"])) {
    $_SESSION["notification"] = [
        'type' => 'danger',
        'message' => 'Silakan Logout Terlebih Dahulu!'
    ];
    header('location: ../dashboard.php');
    exit();
}
?>
<!-- Kode HTML Lainnya -->


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>BMKG</title>
    <meta name="description" content="" />
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/png;base64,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" />
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>
    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />
    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <!-- Page CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />
    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
  </head>
  <body>
    <!-- Content -->
    <?php include '../.includes/toast_notification.php'; ?>
    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">