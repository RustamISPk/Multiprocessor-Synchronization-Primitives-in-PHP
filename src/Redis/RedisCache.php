<?php declare(strict_types=1);

namespace MultiprocessorSynchronization\Redis;

use Redis;

class RedisCache extends Redis
{
    public function __construct()
    {
        $redisHost = getenv('REDIS_HOST');
        $redisPort = (int)getenv('REDIS_PORT');
        parent::__construct();
        $this->connect($redisHost, $redisPort);
    }

    public function setTimeStamp(): void {

    }
}