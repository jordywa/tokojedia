<?php

namespace App\Http\Controllers;

use App\Models\CartDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartDetailController extends Controller
{
    public function openMyCart($userid){

        $cartDetails = CartDetail::where('UserID', $userid)->paginate(4);

        return view('Page.MyCartPage', compact('userid', 'cartDetails'));
    }

    public function addToCart(Request $request, $productid, $userid){

        $quantity = $request->inputQuantity;
        if($quantity === null){
            $quantity = 0;
        }


        $cartDetail = CartDetail::where('UserID', $userid)->where('ProductID', $productid)->first();

        if($cartDetail !== null){
            $data = [
                'detail' => null
            ];
            $validatorExist = Validator::make($data, ['detail' => 'required'], ['detail.required' => 'You have added this item to cart!']);

            return redirect()->back()->withErrors($validatorExist);
        }

        $cartDetail = new CartDetail;

        $cartDetail->UserID = $userid;
        $cartDetail->ProductID = $productid;
        $cartDetail->Quantity = $quantity;

        $cartDetail->save();
        return redirect('/tokojedia/'.$userid.'/home');
    }

    public function removeFromCart($productid, $userid){
        CartDetail::where('ProductID', $productid)->where('UserID', $userid)->delete();

        return redirect()->back();
    }

}
