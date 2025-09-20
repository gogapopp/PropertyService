<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChangeStatusController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($id)
    {
        $property = $this->service->changeStatus($id);
        
        return response()->json([
            'message' => 'status changed',
            'status' => $property->status
        ], 200);
    }
}
