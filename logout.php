<?php
require 'db.php';
// destroy session
session_unset();
session_destroy();
header('Location: login.php');
exit;