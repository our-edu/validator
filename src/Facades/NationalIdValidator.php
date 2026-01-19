<?php

namespace Ouredu\NationalIdValidator\Facades;

use Illuminate\Support\Facades\Facade;

class NationalIdValidator extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Ouredu\NationalIdValidator\NationalIdValidatorManager::class;
    }
}
