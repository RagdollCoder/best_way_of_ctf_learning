<?php
header('Content-Type: text/plain; charset=utf-8');

function line($k, $v = '') {
    if (is_bool($v)) {
        $v = $v ? 'true' : 'false';
    } elseif (is_null($v)) {
        $v = 'null';
    }
    echo str_pad($k, 22, ' ', STR_PAD_RIGHT) . ": " . $v . "\n";
}

echo "=== PHP UPLOAD DEBUG ===\n\n";

/* 基本环境信息 */
line('PHP_VERSION', PHP_VERSION);
line('SAPI', php_sapi_name());
line('REQUEST_METHOD', $_SERVER['REQUEST_METHOD'] ?? '');

/* 上传相关配置 */
echo "\n[upload config]\n";
line('file_uploads', ini_get('file_uploads'));
line('upload_tmp_dir', ini_get('upload_tmp_dir'));
line('sys_temp_dir', sys_get_temp_dir());

/* $_FILES 总览 */
echo "\n[_FILES summary]\n";
line('files_count', count($_FILES));

foreach ($_FILES as $field => $f) {
    echo "\n[file: {$field}]\n";
    line('name', $f['name'] ?? '');
    line('type', $f['type'] ?? '');
    line('size', $f['size'] ?? 0);
    line('error', $f['error'] ?? 'N/A');
    line('tmp_name', $f['tmp_name'] ?? '');

    if (!empty($f['tmp_name'])) {
        line('tmp_exists', file_exists($f['tmp_name']));
        line('tmp_readable', is_readable($f['tmp_name']));
    }
}

echo "\n=== END ===\n";
