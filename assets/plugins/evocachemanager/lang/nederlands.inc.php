<?php
// This manager language uses iso-8859-1: same texts as nederlands-utf8, converted
include __DIR__ . '/nederlands-utf8.inc.php';
foreach ($ecm_lang as $ecm_key => $ecm_text) {
    $ecm_lang[$ecm_key] = mb_convert_encoding($ecm_text, 'ISO-8859-1', 'UTF-8');
}
