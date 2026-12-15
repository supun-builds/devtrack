<?php
if (!defined('DEVTRACK_APP')) { http_response_code(403); exit('Forbidden'); }
function db(): PDO { static $pdo=null; if($pdo) return $pdo; $c=$GLOBALS['app_config'];
 $pdo=new PDO('mysql:host='.$c['db_host'].';dbname='.$c['db_name'].';charset=utf8mb4',$c['db_user'],$c['db_pass'],[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES=>false]);
 $tz=(new DateTime('now',new DateTimeZone(date_default_timezone_get())))->format('P');
 $pdo->exec('SET time_zone = '.$pdo->quote($tz)); return $pdo;
}
