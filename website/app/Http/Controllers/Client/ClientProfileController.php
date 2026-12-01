<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ClientProfileController extends Controller
{
    public function edit(Request $request)
    {
        $clientId = session('client_id');
        if (! $clientId) {
            return redirect('/login');
        }

        $client = Client::findOrFail($clientId);

        return view('client.profile', compact('client'));
    }

    public function update(Request $request)
    {
        $clientId = session('client_id');
        if (! $clientId) {
            return redirect('/login');
        }

        $client = Client::findOrFail($clientId);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:clients,email,'.$client->id,
            'domain' => 'nullable|string|max:255',
        ]);

        $client->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'domain' => $validated['domain'] ?? $client->domain,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $clientId = session('client_id');
        if (! $clientId) {
            return redirect('/login');
        }

        $client = Client::findOrFail($clientId);

        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($validated['current_password'], $client->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        $client->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Password changed successfully.');
    }
}
