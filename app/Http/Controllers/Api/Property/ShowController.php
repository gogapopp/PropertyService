<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Controllers\Controller;
use App\Http\Resources\Property\ShowResource;
use App\Models\Property;
use Illuminate\Http\Request;

class ShowController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $properties = $this->propertyService->show();

        return ShowResource::collection($properties);
    }
}
