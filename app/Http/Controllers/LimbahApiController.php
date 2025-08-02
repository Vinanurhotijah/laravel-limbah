<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Limbah;

class LimbahApiController extends Controller
{
    public function index()
    {
        return response()->json(Limbah::all());
    }
}
