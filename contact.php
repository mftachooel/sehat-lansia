<?php
require_once 'config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Harap isi semua field yang diperlukan!";
    } else {
        // Simpan ke database atau kirim email
        $success = "Pesan Anda telah terkirim! Kami akan membalas dalam 1x24 jam.";
   }
}