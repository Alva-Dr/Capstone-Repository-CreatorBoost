<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Update user details (role, plan, status).
     */
    public function updateUser(Request $request, User $user)
    {
        // Double check permissions
        if (!Auth::check() || !Auth::user()->is_super_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $validated = $request->validate([
            'is_super_admin' => 'required|boolean',
            'subscription_plan' => 'required|string|in:free,pro,premium',
            'subscription_status' => 'required|string|in:active,expired',
        ]);

        $user->update([
            'is_super_admin' => $validated['is_super_admin'],
            'subscription_plan' => $validated['subscription_plan'],
            'subscription_status' => $validated['subscription_status'],
        ]);

        session()->flash('toast_msg', "Successfully updated user {$user->name}.");
        session()->flash('toast_type', 'success');

        return response()->json([
            'success' => true,
            'message' => "Successfully updated user {$user->name}."
        ]);
    }

    /**
     * Delete a user.
     */
    public function deleteUser(User $user)
    {
        // Double check permissions
        if (!Auth::check() || !Auth::user()->is_super_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        // Prevent self deletion
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account!'
            ], 400);
        }

        $userName = $user->name;
        $user->delete();

        session()->flash('toast_msg', "Successfully deleted user {$userName}.");
        session()->flash('toast_type', 'success');

        return response()->json([
            'success' => true,
            'message' => "Successfully deleted user {$userName}."
        ]);
    }
}
