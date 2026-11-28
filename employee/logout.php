<?php
session_start();

// Unset employee session keys
unset($_SESSION['employee_logged_in']);
unset($_SESSION['employee_id']);
unset($_SESSION['employee_code']);
unset($_SESSION['employee_name']);
unset($_SESSION['employee_email']);
unset($_SESSION['employee_role']);

header("Location: login.php?status=logged_out");
exit;
