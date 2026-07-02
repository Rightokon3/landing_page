<?php
require_once __DIR__ . '/../includes/auth.php';
startSecureSession();
session_destroy();
header('Location: /admin/login.php');