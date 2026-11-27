<?php
require_once __DIR__ . '/config/helpers.php';
$_SESSION = [];
session_destroy();
session_start();
flash('success', 'Você saiu da sua conta.');
redirecionar('index.php');
