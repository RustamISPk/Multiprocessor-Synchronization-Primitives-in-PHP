<?php declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use MultiprocessorSynchronization\Redis\RedisCache;
use MultiprocessorSynchronization\Synchronizator\MultiprocessorSynchronizator;

$processName = $argv[1] ?? 'defaultProcess';
$multiprocessorSynchronizator = new MultiprocessorSynchronizator(new RedisCache());
$counter = 0;
while(true) {
    $timeStamp = $multiprocessorSynchronizator->await(50000);
    print_r("Процесс - {$processName}, timeStamp - " . $timeStamp . PHP_EOL);
}
