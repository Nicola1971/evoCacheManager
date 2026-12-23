<?php
/**
 * EvoCacheManager - endpoint AJAX
 * Compatibile Evolution CMS 1.4.x / PHP 7.4 – 8.4
 */
if (!isset($_POST['fun'])) {
    die('What are you doing? Get out of here!');
}

$fun  = (string)$_POST['fun'];
$part = isset($_POST['part']) ? max(1, (int)$_POST['part']) : 2;

// Qualsiasi output (warning, deprecation del core su PHP 8.x) finisce nel buffer
// e viene scartato prima di stampare il JSON.
ob_start();

define('MODX_API_MODE', true);
include_once dirname(__FILE__) . '/../../../index.php';

$modx->db->connect();
if (empty($modx->config)) {
    $modx->getSettings();
}

if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    $modx->sendRedirect($modx->config['site_url']);
}

require_once __DIR__ . '/evocachemanager.functions.php';

// Solo utenti loggati al manager
if (empty($_SESSION['mgrInternalKey'])) {
    ecm_output(array('error' => 'not authorized'), 403);
}

@set_time_limit(600);

/**
 * Titolo di una pagina, sempre in UTF-8 come richiede il JSON
 */
function ecm_title($modx, $id)
{
    $res   = $modx->db->select('pagetitle', $modx->getFullTableName('site_content'), 'id = ' . (int)$id);
    $title = (string)$modx->db->getValue($res);
    if (!preg_match('//u', $title)) {
        $charset = !empty($modx->config['modx_charset']) ? $modx->config['modx_charset'] : 'ISO-8859-1';
        $title   = mb_convert_encoding($title, 'UTF-8', strtoupper($charset) === 'UTF-8' ? 'ISO-8859-1' : $charset);
    }

    return $title;
}

/**
 * Pulisce il buffer e invia la risposta JSON
 */
function ecm_output(array $data, $status = 200)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($data);
    exit;
}

if ($fun === 'get' || $fun === 'init') {
    $docs    = ecm_cacheable_docs($modx);
    $enabled = !empty($modx->config['enable_cache']);
    $online  = !empty($modx->config['site_status']);
    $skipped = array();
    $next    = 0;
    $error   = '';

    if ($fun === 'get' && $enabled && $online) {
        if (!function_exists('curl_init')) {
            $error = 'PHP cURL';
        } else {
            // Le pagine possono essere lente: non blocca le altre schede del manager
            session_write_close();

            // Si procede per ID crescente: una pagina che non va in cache viene saltata, non riprovata
            $after  = isset($_POST['after']) ? (int)$_POST['after'] : 0;
            $start  = microtime(true);
            $failed = 0;
            $done   = 0;
            $ch     = ecm_curl();
            foreach (array_diff($docs, ecm_cached_docs($modx)) as $id) {
                if ($id <= $after) {
                    continue;
                }
                if ($done >= $part || ($done > 0 && microtime(true) - $start > 15)) {
                    $next = $after;
                    break;
                }
                list($reason, $detail) = ecm_cache_page($modx, $ch, $id);
                $after = $id;
                $done++;
                if ($reason !== '') {
                    $skipped[] = array('id' => $id, 'title' => ecm_title($modx, $id), 'reason' => $reason, 'detail' => $detail);
                }
                $failed = $reason === 'connection' ? $failed + 1 : 0;
                if ($failed >= 3) {
                    $error = $detail; // il sito non risponde a se stesso: inutile insistere
                    break;
                }
            }
            clearstatcache();
        }
    }

    $all    = count($docs);
    $cached = count(array_intersect($docs, ecm_cached_docs($modx)));

    ecm_output(array(
        'count_cached_docs' => $cached,
        'count_all_docs'    => $all,
        'perc'              => $all > 0 ? (int)floor($cached / $all * 100) : 0,
        'enabled'           => $enabled,
        'online'            => $online,
        'next'              => $next,
        'skipped'           => $skipped,
        'error'             => $error,
    ));
}

if ($fun === 'clear') {
    $modx->clearCache('full');
    ecm_output(array('result' => true));
}

ecm_output(array('error' => 'unknown action'), 400);
