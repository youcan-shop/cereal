<?php

use YouCanShop\Cereal\Contracts\SerializationHandler;
use YouCanShop\Cereal\LazySerializationHandler;

if (!function_exists('cereal_lazy')) {
    /**
     * @param class-string<SerializationHandler> $class
     */
    function cereal_lazy(string $class): LazySerializationHandler
    {
        return new LazySerializationHandler($class);
    }
}
