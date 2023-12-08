<?php

$str = $argv[1];
$dif = 0;
for ($i = 0; $i < strlen($str); $i++) {
    echo $aff = substr($str, $i, 30);
    if (strlen($aff) < 30) {
        $diff = 30 - strlen($aff);
        echo substr($str, 0, $diff);
    }
    echo PHP_EOL;
    shell_exec('ls');
}
