<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    public function createShop(Request $request, $userid){

        $rules = [
            'inputShopName'=> 'required',
            'inputShopImage'=> 'image'
        ];

        $messages = [
            'required'=> 'please fill the shop name!',
            'image'=> 'shop image must be in image format!'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }
        $shop = new Shop();
        $shop->ShopName = $request->inputShopName;

        if($request->inputShopImage != null){
            $image = $request->file('inputShopImage');
            $imageName = $request->inputShopName."_".$image->getClientOriginalName();

            Storage::putFileAs('public/images', $image, $imageName);
            $imageUrl = 'images/'.$imageName;
            $shop->ShopImageUrl = $imageUrl;
        } else{
            $shop->ShopImageUrl = $request->inputShopImage;
        }
        $shop->UserIDSeller = $userid;

        $shop->save();

        return redirect('/tokojedia/'.$userid.'/profile');
    }
}
