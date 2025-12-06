<?php
require_once "config.php";
session_destroy();
redirect("../frontend/login_form.php");
?>