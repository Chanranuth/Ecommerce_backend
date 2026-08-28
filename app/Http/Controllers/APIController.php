<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class APIController extends Controller
{
    public function countHoldSale(Request $request)
    {
        $data = DB::select("call spMobileCountHoldSale()");
        return response()->json(["data" => $data]);
    }

    public function confirmSale(Request $request)
    {
        $validated = $request->validate([
            'hold_id'  => 'required|integer',
            'name'     => 'required|string',
            'price'    => 'required|numeric',
            'currency' => 'required|string',
            'order_qt' => 'required|integer|min:1',
        ]);

        $data = DB::select("call spMobileSale(?,?,?,?,?)", [
            $validated['hold_id'],
            $validated['name'],
            $validated['price'],
            $validated['currency'],
            $validated['order_qt'],
        ]);

        return response()->json(["data" => $data]);
    }

    public function updateQty(Request $request)
    {
        $validated = $request->validate([
            'hold_id' => 'required|integer',
            'status'  => 'required|in:+,-',
        ]);

        $data = DB::select("call spMobileUpdateQty(?,?)", [
            $validated['hold_id'],
            $validated['status'],
        ]);

        return response()->json(["data" => $data]);
    }

    public function getHoldProduct(Request $request)
    {
        $data = DB::select("call spMobileGetHoldProduct()");
        return response()->json(["data" => $data]);
    }

    public function holdInsert(Request $request)
    {
        // spMobileHoldInsert expects 4 params: product_id, name, price, currency.
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'name'       => 'required|string',
            'price'      => 'required|numeric',
            'currency'   => 'required|string',
        ]);

        $data = DB::select("call spMobileHoldInsert(?,?,?,?)", [
            $validated['product_id'],
            $validated['name'],
            $validated['price'],
            $validated['currency'],
        ]);

        return response()->json(["data" => $data]);
    }

    public function getCategory(Request $request)
    {
        $data = DB::select("call spMobileGetCategory()");
        return response()->json(["data" => $data]);
    }

    public function getAllProducts(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer',
        ]);

        $data = DB::select("call spMobileGetProduct(?)", [$validated['category_id']]);
        return response()->json(["data" => $data]);
    }

    public function getUserInfo(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
        ]);

        $data = DB::select("call spMobileGetUserInfo(?)", [$validated['user_id']]);
        return response()->json(["data" => $data]);
    }

    public function getModule(Request $request)
    {
        // $role = $request->input('role', $request->user()?->role);

        $validated = $request->validate([
            'role' => 'required|string',
        ]);

        $data = DB::select("call spMobileGetModule(?)", [$validated['role']]);
        return response()->json(["data" => $data]);
    }

    public function testRoute(Request $request)
    {
        $data = DB::select("call test()");
        return response()->json(["data" => $data]);
    }

    public function userLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::Where("email",$request->email)->first();

        if(!$user){
            return response()->json([
                "message" => "User not found!!"
            ],404);
        }

        if(!Hash::check($request->password,$user->password)){
            return response()->json([
                "message" => "Invalid credentials"
            ],401);
        }

        $token_result = $user->createToken("auth_token");
        $token = $token_result->plainTextToken;

        $cookie = cookie(
            "auth_token",
            $token,
            60*24,
            null,
            true,
            true,
            false,
            "Strict"
        );

        return response()->json([
            "message" => "Login Successful!",
            "data" => $user,
            "token" => $token
        ],200)->withCookie($cookie);
    }

    public function uploadUsersImage(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'image'   => 'required|image|max:5120', 
        ]);

        $path = $request->file('image')->store('user_images', 'public');

        return response()->json([
            'data' => [
                'user_id' => $validated['user_id'],
                'path'    => $path,
                'url'     => Storage::disk('public')->url($path),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|string|email|unique:users,email|max:255",
            "password" => "required|string|min:8",
            'role' => 'required|in:admin,user',
        ]);

        $user = User::create([
            "name"     => $validated['name'],
            "email"    => $validated['email'],
            "password" => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        return response()->json([
            'message' => 'Create user successfully',
            'data' => $user
        ], 201);
    }
}