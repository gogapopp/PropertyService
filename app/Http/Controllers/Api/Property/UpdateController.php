<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Property\UpdateRequest;
use Illuminate\Http\Request;

class UpdateController extends BaseController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UpdateRequest $request, $id)
    {
        $data = $request->validated();
        
        $property = $this->service->update($id, $data);
        
        return response()->json([
            'message' => 'property updated',
            'data' => $property
        ], 200);
    }
}
