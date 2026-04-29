<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'loan_portal';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

session_start();

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function ensureUser()
{
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function ensureAdmin()
{
    if (!isset($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}
?>
