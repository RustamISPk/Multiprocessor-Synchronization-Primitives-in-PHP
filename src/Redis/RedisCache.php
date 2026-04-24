<?php declare(strict_types=1);

namespace MultiprocessorSynchronization\Redis;

use Redis;

class RedisCache extends Redis
{
    public function __construct()
    {
//        $redisHost = getenv('REDIS_HOST');
//        $redisPort = (int)getenv('REDIS_PORT');
        parent::__construct();
//        $this->connect($redisHost, $redisPort);
        $this->connect('127.0.0.1');
    }

    public function setTimeStamp(float $delay): void
    {
        $this->set('last_request_timestamp', $delay);
//        $this->exec();
    }

    public function getTimeStamp(): float
    {
//        $this->multi();
        $currentTimestamp = (float)$this->get('last_request_timestamp');

        if (empty($currentTimestamp)) {
            $currentTimestamp = (float)microtime(true);

            $this->setTimeStamp($currentTimestamp);
        }
        return $currentTimestamp;
    }

}