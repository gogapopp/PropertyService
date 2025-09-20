<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use App\Services\CurrencyService;

class BaseController extends Controller
{
    public $propertyService;
    public $currencyService;

    public function __construct(PropertyService $propertyService, CurrencyService $currencyService)
    {
        $this->propertyService = $propertyService;
        $this->currencyService = $currencyService;
    }
}
