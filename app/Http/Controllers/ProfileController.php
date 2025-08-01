<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        $user = $request->user()->load('customerDetails');

        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $user instanceof MustVerifyEmail,
            'status' => session('status'),
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();
        $request->user()->load('customerDetails');
        $validatedData = $request->validated();
        
        if ($validatedData['image']) {
            // Delete old image if it exists
            if ($request->user()->customerDetails && $request->user()->customerDetails->image) {
                Storage::disk('public')->delete($request->user()->customerDetails->image);
            }
            // Store new image
            $imagePath = $validatedData['image']->store('users', 'public');
            $validatedData['image'] = $imagePath;
        }else{
            unset($validatedData['image']);
        }

        // Check if customerDetails exist, if not create them
        $customerDetails = $request->user()->customerDetails()->firstOrCreate(
            ['user_id' => $request->user()->id],
            $request->only($validatedData)
        );

        // If customerDetails already exist, update them
        if ($customerDetails->exists) {
            $customerDetails->update($validatedData);
        }
        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
