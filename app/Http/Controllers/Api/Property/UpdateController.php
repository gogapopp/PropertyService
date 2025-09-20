<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Requests\Property\UpdateRequest;

class UpdateController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UpdateRequest $request, $id)
    {
        $data = $request->validated();
        
        $property = $this->propertyService->update($id, $data);
        
        return response()->json([
            'message' => 'property updated',
            'data' => $property
        ], 200);
    }
}
