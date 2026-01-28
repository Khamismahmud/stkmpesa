<?php
$callbackJSON = file_get_contents('php://input');
$log = fopen('logs/stk_callback.log','a');
fwrite($log, date('Y-m-d H:i:s')." -> ".$callbackJSON."\n");
fclose($log);
?>