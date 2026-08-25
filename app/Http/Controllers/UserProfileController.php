<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{

    public function index()
    {
        return UserProfile::all();
    }


    public function show($id)
    {
        return UserProfile::findOrFail($id);
    }


    public function store(Request $request)
    {

        return UserProfile::create([
            "name"=>$request->name,
            "email"=>$request->email
        ]);

    }

}