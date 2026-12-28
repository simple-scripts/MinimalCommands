<?php

namespace Simple Scripts\MinimalCommands\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Simple Scripts\MinimalCommands\MinimalCommands
 */
class MinimalCommands extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Simple Scripts\MinimalCommands\MinimalCommands::class;
    }
}
