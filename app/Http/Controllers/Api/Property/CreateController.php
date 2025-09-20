<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Requests\Property\CreateRequest;
use App\Http\Resources\Property\ShowResource;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CreateController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CreateRequest $request)
    {
        $data = $request->validated();
        
        $this->service->store($data);
            
        return response()->json([
                'message' => 'created'
            ], 201);
    }
}
