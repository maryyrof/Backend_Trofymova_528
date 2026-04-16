<?php
session_start();

// Визначаємо базовий шлях
$basePath = '/BackEnd_Practice2_Trofymova';

session_destroy();

// ✅ Редирект на головну
header("Location: " . $basePath . "/");
exit;
?>
