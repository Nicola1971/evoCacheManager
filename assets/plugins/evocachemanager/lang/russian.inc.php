<?php
// This manager language uses windows-1251: same texts as russian-UTF8, converted
include __DIR__ . '/russian-UTF8.inc.php';
foreach ($ecm_lang as $ecm_key => $ecm_text) {
    $ecm_lang[$ecm_key] = mb_convert_encoding($ecm_text, 'Windows-1251', 'UTF-8');
}
