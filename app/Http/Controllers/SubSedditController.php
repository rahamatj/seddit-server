<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubSeddit;

class SubSedditController extends Controller
{
    public function index()
    {
        $subSeddits = SubSeddit::all();

        return response()->json($subSeddits);
    }
}
