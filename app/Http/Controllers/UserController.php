<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $token = $user->createToken('api-token', [], now()->addMinutes(5))->plainTextToken;
        return response()->json(['token' => $token]);
    }

    public function store(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return response()->json($user);
    }

    public function index()
    {
        return response()->json(User::all());
    }

    public function show($id)
    {
        return response()->json(User::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $u = User::findOrFail($id);
        $u->update($request->all());
        return response()->json($u);
    }

    public function destroy($id)
    {
        return response()->json(User::destroy($id));
    }

    public function stats()
    {
        return response()->json([
            'per_day' => User::selectRaw('DATE(created_at) as day, COUNT(*) as total')->groupBy('day')->get(),
            'per_week' => User::selectRaw('YEARWEEK(created_at) as week, COUNT(*) as total')->groupBy('week')->get(),
            'per_month' => User::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as total')->groupBy('month')->get()
        ]);
    }
}
