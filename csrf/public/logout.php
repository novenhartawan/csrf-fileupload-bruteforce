<?php
require_once __DIR__ . '/../lib/bootstrap.php';
session_destroy();
header('Location: /index.php');
