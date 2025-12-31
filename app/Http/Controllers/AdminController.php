<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProperty'    => Property::count(),
            'propertySale'     => Property::where('status', 'Sale')->count(),
            'propertyRent'     => Property::where('status', 'Rent')->count(),
            'latestProperties' => Property::all(),
        ]);
    }

}
