<?php

namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class GetJobPostDataFacade extends Facade{
protected static function getFacadeAccessor(){
    return "GetJobPostDataRecord";
}


}



?>