<?php

namespace TurkeySms\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class TurkeySms extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor()
    {
        return 'turkeysms';
    }
}
