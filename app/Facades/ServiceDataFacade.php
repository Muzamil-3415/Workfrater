<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class ServiceDataFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return "ServiceData";
    }

}


?>