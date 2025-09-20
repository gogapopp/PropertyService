<?php

namespace App\Http\Controllers\Api\Property;

class ChangeStatusController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($id)
    {
        $property = $this->propertyService->changeStatus($id);
        
        return response()->json([
            'message' => 'status changed',
            'status' => $property->status
        ], 200);
    }
}
