<?php
require dirname(__DIR__).'/config/bootstrap.php';
try{$pdo=db();foreach(['users','projects','tasks','task_history'] as $t){$pdo->query("SELECT COUNT(*) FROM `$t`");echo "PASS - $t table\n";}}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
