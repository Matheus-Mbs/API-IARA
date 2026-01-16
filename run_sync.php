<?php
$output = [];
$result = 0;

exec("python " . __DIR__ . "/sync_sheets.py 2>&1", $output, $result);
echo implode("\n", $output);
?>