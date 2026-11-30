<?php

namespace YouCanShop\Cereal;

use Illuminate\Container\Container;
use YouCanShop\Cereal\Contracts\Serializable;
use YouCanShop\Cereal\Contracts\SerializationHandler;

class LazySerializationHandler implements SerializationHandler
{
    /** @var class-string<SerializationHandler> */
    private string $class;

    private ?SerializationHandler $handler = null;

    /**
     * @param class-string<SerializationHandler> $class
     */
    public function __construct(string $class)
    {
        $this->class = $class;
    }

    public function serialize(Serializable $serializable, $value)
    {
        return $this->handler()->serialize($serializable, $value);
    }

    public function deserialize(Serializable $serializable, $value)
    {
        return $this->handler()->deserialize($serializable, $value);
    }

    private function handler(): SerializationHandler
    {
        return $this->handler ??= class_exists(Container::class)
            ? Container::getInstance()->make($this->class)
            : new $this->class();
    }
}
