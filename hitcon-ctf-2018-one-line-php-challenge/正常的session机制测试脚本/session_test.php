<?php
// session_start 必须在任何输出之前
session_start();

echo "session_id = " . session_id() . PHP_EOL;
echo "save_path = " . session_save_path() . PHP_EOL;

// 写 session
$_SESSION['user'] = 'admin';
$_SESSION['login'] = true;

// 读 session
echo $_SESSION['user'];   // admin
