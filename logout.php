<?php
// TODO 1: PREPARING ENVIRONMENT
session_start();

// TODO 2: ROUTING - знищуємо сесію та перенаправляємо
session_destroy();
header('Location: login.php');
exit;

// TODO 3-4: не потрібні для logout
