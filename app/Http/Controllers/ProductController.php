<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{

    public function openHome($userid){

        $products = Product::whereRelation('shop', 'UserIDSeller', '!=', $userid)->paginate(8);

        return view('Page.HomePage', compact('products', 'userid'));
    }

    public function search(Request $request, $userid){
        if($request->inputSearch === null){
            return redirect()->back();
        }

        $products = Product::whereRelation('shop', 'ShopName', 'LIKE', '%'.$request->inputSearch.'%')->orWhere('ProductName', 'LIKE', '%'.$request->inputSearch.'%')->whereRelation('shop', 'UserIDSeller', '!=', $userid)->paginate(8);

        return view('Page.HomePage', compact('products', 'userid'));
    }

    public function openManage($userid){

        $products = Product::whereRelation('shop', 'UserIDSeller', $userid)->paginate(4);

        $shop = Shop::where('UserIDSeller', $userid)->first();

        return view('Page.ManageProductPage', compact('userid', 'products', 'shop'));
    }

    public function openDetailShop($userid, $shopid){

        $products = Product::whereRelation('shop', 'ShopID', $shopid)->paginate(4);
        $shop = Shop::where('ShopID', $shopid)->first();

        return view('Page.DetailShopPage', compact('userid', 'products', 'shop'));
    }

    public function openDetailProduct($userid, $productid){
        $product = Product::where('ProductID', $productid)->first();

        return view('Page.DetailProductPage', compact('product', 'userid'));
    }

    public function openCreate($userid, $shopid){
        $shop = Shop::where('ShopID', $shopid)->first();
        return view('Page.CreateProductPage', compact('userid', 'shop'));
    }

    public function create(Request $request, $shopid, $userid){

        $rule = [
            'inputProductName' => 'required',
            'inputProductPrice' => 'required|numeric|min:1',
            'inputProductStock' => 'required|numeric|min:1',
            'inputProductImage' => 'required|image',
            'inputProductDescription' => 'required|max:200'
        ];

        $messages = [
            'required' => 'fill all inputs!',
            'inputProductPrice.numeric' => 'product price must be numeric!',
            'inputProductStock.numeric' => 'product stock must be numeric!',
            'image' => 'Invalid Image file!',
            'inputProductDescription.max' => 'you exceeded maximum description length (200 characters)'
        ];


        $validator = Validator::make($request->all(), $rule, $messages);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }

        $image = $request->file('inputProductImage');

        $imageName = "ProductImage_".$image->getClientOriginalName();

        Storage::putFileAs('public/images', $image, $imageName);
        $imageUrl = 'images/'.$imageName;

        $product = new Product();

        $product->ProductName = $request->inputProductName;
        $product->ProductPrice = $request->inputProductPrice;
        $product->ProductStock = $request->inputProductStock;
        $product->ProductImageUrl = $imageUrl;
        $product->ProductDescription = $request->inputProductDescription;
        $product->ShopID = $shopid;

        $product->save();

        return redirect('/tokojedia/'.$userid.'/manageProduct');
    }

    public function openUpdate($userid, $shopid, $productid){

        $product = Product::where('ProductID', $productid)->first();

        $shop = Shop::where('ShopID', $shopid)->first();

        return view('Page.UpdateProductPage', compact('userid', 'shop', 'product'));

    }

    public function update(Request $request, $productid, $userid){

        $rule = [
            'inputProductName' => 'required',
            'inputProductPrice' => 'required|numeric|min:1',
            'inputProductStock' => 'required|numeric|min:1',
            'inputProductImage' => 'image',
            'inputProductDescription' => 'required|max:200'
        ];

        $messages = [
            'required' => 'fill all inputs!',
            'inputProductPrice.numeric' => 'product price must be numeric!',
            'inputProductStock.numeric' => 'product stock must be numeric!',
            'image' => 'Invalid Image file!',
            'inputProductDescription.max' => 'you exceeded maximum description length (200 characters)'
        ];


        $validator = Validator::make($request->all(), $rule, $messages);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }


        if($request->inputProductImage !== null){
            $image = $request->file('inputProductImage');

            $imageName = "ProductImage_".$image->getClientOriginalName();

            Storage::putFileAs('public/images', $image, $imageName);
            $imageUrl = 'images/'.$imageName;

            $product = Product::where('ProductID', $productid)->first();

            File::delete('storage/'.$product->ProductImageUrl);

            Product::where('ProductID', $productid)->update([
                'ProductImageUrl' => $imageUrl
            ]);

        }

        Product::where('ProductID', $productid)->update([
            "ProductName" => $request->inputProductName,
            "ProductPrice" => $request->inputProductPrice,
            "ProductStock" => $request->inputProductStock,
            "ProductDescription" => $request->inputProductDescription
        ]);

        return redirect('/tokojedia/'.$userid.'/manageProduct');
    }

    public function delete($productid){
        Product::where('ProductID', $productid)->delete();

        return redirect()->back();
    }
}
