<?php declare(strict_types=1);

namespace MultiprocessorSynchronization\Synchronizator;

use MultiprocessorSynchronization\Redis\RedisCache;

class MultiprocessorSynchronizator
{
    public function __construct(private readonly RedisCache $redisCache)
    {}

    public function await($delay = 0.3): float
    {
        $currentTimeStamp = microtime(true);
        $redisTimeStamp = $this->redisCache->getTimeStamp();

        if ($redisTimeStamp <= $currentTimeStamp) {
            $delay += $currentTimeStamp;
            $this->redisCache->setTimeStamp($delay);
        } else {
            $delay += $redisTimeStamp;
            $this->redisCache->setTimeStamp($delay);
            $toSleep = $redisTimeStamp - $currentTimeStamp;
            usleep((int)ceil($toSleep));
        }

        return $delay;
    }

}