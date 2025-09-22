<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Requests\Property\CreateRequest;
use Illuminate\Support\Facades\Log;

class CreateController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CreateRequest $request)
{
    $data = $request->validated();
        
        $this->propertyService->store($data);
            
        return response()->json([
                'message' => 'created'
            ], 201);
    }
}
