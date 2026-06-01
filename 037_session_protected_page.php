<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
    echo "Access denied. Please login first.";
    exit;
}
echo "Welcome to protected page!";
