<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Resources\Property\ShowResource;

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
