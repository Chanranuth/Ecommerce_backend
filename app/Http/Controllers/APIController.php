<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class APIController extends Controller
{
    public function ComfirmSale(Request $request){
            // $user_id=$request->input('user_id');
            $hold_id = $request->input("hold_id");
            $name = $request->input("name");
            $price = $request->input("price");
            $currency = $request->input("currency");
            $order_qt = $request->input("order_qt");
            $data=DB::select("call spMobileSale(?,?,?,?,?)",[$hold_id,$name,$price,$currency,$order_qt]);
            return response()->json([
                "data"=>$data
            ]);
    }
    public function UpdateQty(Request $request){
            // $user_id=$request->input('user_id');
            $hold_id = $request->input("hold_id");
            $status = $request->input("status");
            $data=DB::select("call spMobileUpdateQty(?,?)",[$hold_id,$status]);
            return response()->json([
                "data"=>$data
            ]);
    }
    public function getHoldProduct(Request $request){
            // $user_id=$request->input('user_id');
            $data=DB::select("call spMobileGetHoldProduct()");
            return response()->json([
                "data"=>$data
            ]);
    }
    public function getHoldInsert(Request $request){
            // $user_id=$request->input('user_id');
            $name = $request->input("name");
            $price = $request->input("price");
            $currency = $request->input("currency");
            $data=DB::select("call spMobileHoldInsert(?,?,?)", [$name,$price,$currency]);
            return response()->json([
                "data"=>$data
            ]);
    }   
    public function getCategory(Request $request){
            // $user_id=$request->input('user_id');
            $data=DB::select("call spMobileGetCategory()");
            return response()->json([
                "data"=>$data
            ]);
    }    
    public function getAllProducts(Request $request){
            // $user_id=$request->input('user_id');
            $category_id=$request->input('category_id');
            $data=DB::select("call spMobileGetProduct(?)", [$category_id]);
            return response()->json([
                "data"=>$data
            ]);
    }    
    public function getUserInfo(Request $request){
            $user_id=$request->input('user_id');
            $data=DB::select("call spMobileGetUserInfo(?)", [$user_id]);
            return response()->json([
                "data"=>$data
            ]);
    }
    public function getModule(Request $request){
        $role=$request->input('role');
        $data=DB::select("call spMobileGetModule(?)", [$role]);
        return response()->json([
            "data"=>$data
        ]);
    }
    public function testRoute(Request $request){
        $data=DB::select("call test()");
        // $data=Db::table("users")->where("id", 2)->get();
        return response()->json([
            "data"=>$data
        ]);
    }
    public function userLogin(Request $request){
        $email=$request->input('email');
        $password=$request->input('password');
        $data=DB::select("call spMobileLogin(?,?)", [$email,$password]);
        // $data=Db::table("users")->where("id", 2)->get();
        return response()->json([
            "data"=>$data
        ]);
    }
}
