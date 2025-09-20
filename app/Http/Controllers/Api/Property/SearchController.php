<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Controllers\Controller;
use App\Http\Resources\Property\ShowResource;
use Illuminate\Http\Request;

class SearchController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $properties = $this->service->search($request->query());

        return ShowResource::collection($properties);
    }
}
