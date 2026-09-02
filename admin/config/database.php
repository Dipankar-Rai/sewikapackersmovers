<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Admin panel database connection.
 *
 * Credentials come from deploy-config.php in the project root, which picks the
 * local or the live set based on the hostname the request arrived on. That is
 * the only file to edit when moving between XAMPP and GoDaddy — never this one.
 */
require_once dirname(dirname(__DIR__)) . '/deploy-config.php';

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
    'dsn'      => '',
    'hostname' => SEWIKA_DB_HOST,
    'username' => SEWIKA_DB_USER,
    'password' => SEWIKA_DB_PASS,
    'database' => SEWIKA_DB_NAME,
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    // Show MySQL errors while developing, stay silent on the live site so a
    // failed query cannot print the schema or credentials to a visitor.
    // Live failures are recorded in admin/logs/ instead (log_threshold = 1).
    'db_debug' => ! SEWIKA_IS_LIVE,
    'cache_on' => FALSE,
    'cachedir' => '',
    // Matches db/sewikapm-schema.sql, which is utf8 / utf8_general_ci
    // throughout. Connecting as utf8mb4 against utf8 columns provokes
    // "Illegal mix of collations" on joins, so keep the two in step.
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt'  => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    // Retaining every query costs memory for no benefit once the profiler is
    // off, and shared hosting memory limits are tight.
    'save_queries' => ! SEWIKA_IS_LIVE
);
