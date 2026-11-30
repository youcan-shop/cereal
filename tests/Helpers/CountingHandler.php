<?php

namespace Tests\Helpers;

use YouCanShop\Cereal\Contracts\Serializable;
use YouCanShop\Cereal\Contracts\SerializationHandler;

class CountingHandler implements SerializationHandler
{
    public static int $built = 0;

    public function __construct()
    {
        self::$built++;
    }

    public function serialize(Serializable $serializable, $value): string
    {
        return $value->getId();
    }

    public function deserialize(Serializable $serializable, $value): Something
    {
        return (new Something($value))->setProcessed(true);
    }
}
