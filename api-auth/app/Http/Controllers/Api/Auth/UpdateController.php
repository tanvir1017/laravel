<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    public function update(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $validated = $request->validate([
            'password' => 'required|string|min:8',
            'name' => 'sometimes|string|max:255',
        ]);

        if(isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);
        
        \Log::info('Update endpoint hit', ['request' => $request->all()]);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ]);
    }
}
