<?php

namespace App\Http\Controllers\Admin;
use Storage;

use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\CustomerDetails;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('type', 2)
                 ->where('id', '!=', Auth::id())
                 ->get() ?? [];
        return Inertia::render('Admin/Customers/Index', [
            'users' => $users,
        ]);
    }

    public function get()
    {
        $users = User::all();
        return Inertia::render('User', [
            'users' => $users,
        ]);
    }

    public function show(User $user)
    {
        $user->load('customerDetails', 'orders');
        return Inertia::render('Admin/Customers/Show', [
            'user' => $user,
        ]);
    }


    // Show the form for creating a new user
    public function create()
    {
        return Inertia::render('Admin/Customers/Create');
    }

    // Store a newly created user
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust validation rules as needed
            'phone' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'preferred_contact_method' => 'required|in:phone,email,text,whatsapp',
            'current_address' => 'nullable|string|max:255',
            'delivery_address' => 'nullable|string|max:255',
            'payment_method' => 'required|in:bank,venmo,zelle,paypal,cashapp',
            'payment_details' => 'nullable|string|max:255',
        ]);


        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'type' => 2 // by default customer
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('users', 'public'); // Store in 'storage/app/public/brands'
            $validatedData['image'] = $imagePath;
        }

        CustomerDetails::create([
            'user_id' => $user->id,
            'phone' => $validatedData['phone'],
            'whatsapp' => $validatedData['whatsapp'],
            'image' => $validatedData['image'],
            'preferred_contact_method' => $validatedData['preferred_contact_method'],
            'current_address' => $validatedData['current_address'],
            'delivery_address' => $validatedData['delivery_address'],
            'payment_method' => $validatedData['payment_method'],
            'payment_details' => $validatedData['payment_details'],
        ]);

        return redirect()->route('customers.index')->with('success', 'User created successfully.');
    }

    // Show the form for editing a user
    public function edit(User $user)
    {
        $user->load('customerDetails');

        return Inertia::render('Admin/Customers/Edit', [
            'user' => $user,
        ]);
    }

    // Update the specified user
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'image' => 'nullable', // Adjust validation rules as needed
            'phone' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'preferred_contact_method' => 'required|in:phone,email,text,whatsapp',
            'current_address' => 'nullable|string|max:255',
            'delivery_address' => 'nullable|string|max:255',
            'payment_method' => 'required|in:bank,venmo,zelle,paypal,cashapp',
            'payment_details' => 'nullable|string|max:255',
        ]);


        $user->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => isset($validatedData['password']) ? Hash::make($validatedData['password']) : $user->password,
        ]);
        $user->load('customerDetails');
        // dd( $request->image,$request->image !== $user->image,$user->customerDetails->image);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }
            // Store new image
            $imagePath = $request->file('image')->store('users', 'public');
            $validatedData['image'] = $imagePath;
        }else{
            unset($validatedData['image']);
        }


        $customerDetails = $user->customerDetails()->firstOrCreate(
            ['user_id' => $user->id],
            $validatedData
        );

        // If customerDetails already exist, update them
        if ($customerDetails->exists) {
            $customerDetails->update($validatedData);
        }

        return redirect()->route('customers.index')->with('success', 'User updated successfully.');
    }

    // Remove the specified user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('customers.index')->with('success', 'User deleted successfully.');
    }
}
