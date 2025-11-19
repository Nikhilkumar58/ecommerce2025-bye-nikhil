<?php
// Session start karo
session_start();

// Saare session variables ko destroy karo (admin logout ho jayega)
session_destroy();

// Login page pe redirect karo
header('Location: login.php');
exit();
?>
