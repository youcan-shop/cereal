<?php

namespace Tests\Unit;

use Tests\Helpers\CountingHandler;
use Tests\Helpers\Something;
use Tests\Helpers\Wrapper;
use YouCanShop\Cereal\LazySerializationHandler;
use YouCanShop\Cereal\SerializationHandlerFactory;

it('builds a lazy handler on first use only', function () {
    CountingHandler::$built = 0;

    SerializationHandlerFactory::getInstance()->addLazyHandler(Something::class, CountingHandler::class);

    expect(CountingHandler::$built)->toBe(0);

    $handler = SerializationHandlerFactory::getInstance()->getHandler(Something::class);
    $wrapper = new Wrapper(new Something('a'));

    expect($handler)->toBeInstanceOf(LazySerializationHandler::class)
        ->and($handler->serialize($wrapper, new Something('a')))->toBe('a')
        ->and($handler->deserialize($wrapper, 'b')->getId())->toBe('b')
        ->and($handler->deserialize($wrapper, 'c')->isProcessed())->toBeTrue()
        ->and(CountingHandler::$built)->toBe(1);
});

it('adds a map of lazy handlers', function () {
    CountingHandler::$built = 0;

    SerializationHandlerFactory::getInstance()->addLazyHandlers([Something::class => CountingHandler::class]);

    expect(SerializationHandlerFactory::getInstance()->getHandler(Something::class))
        ->toBeInstanceOf(LazySerializationHandler::class)
        ->and(CountingHandler::$built)->toBe(0);
});
