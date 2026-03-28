<?php
session_start();
session_unset();
session_destroy();
header("Location: /cinetex/admin/login.php");
exit();
