<?php
require_once __DIR__ . "/includes/helpers.php";
admin_session_start();
destroy_admin_session();
header("Location: login.php");
exit();
