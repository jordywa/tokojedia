<?php

namespace App\Http\Controllers;

use App\Models\CardDetail;
use App\Models\CartDetail;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon as SupportCarbon;
use Illuminate\Support\Facades\Validator;
use PDO;

class TransactionController extends Controller
{
    function checkDetailsQuantity($cartDetails){
        foreach($cartDetails as $cd){
            $dataQuantity =[
                'Quantity' => $cd->Quantity
            ];

            $validator = Validator::make($dataQuantity, ['Quantity' => 'required|gt:0'], ['Quantity.min' => 'Quantity Must not be 0']);

            if($validator->fails()){
                return $validator;
            }

            $product = Product::where("ProductID", $cd->ProductID)->first();

            if($product->ProductStock < $cd->Quantity){
                $data = [
                    'quantity' => null
                ];
                $validatorQuantity = Validator::make($data, ['quantity' => 'required'], ['quantity.required' => 'Input Product is more than stock!']);

                return $validatorQuantity;
            }
        }

        return null;
    }

    function getCartDetails($data, $userid){
            $i = 0;
            $isOn = false;
            $cartDetails = [];
            $currQty = 0;
            foreach($data as $key => $value){
                if($key == 'selectedProduct_'.$i){
                    $isOn = true;
                }

                if($isOn){
                    if($key == 'inputQuantity_'.$i){
                        $currQty = $value;
                    }
                    if($key == 'productID_'.$i){
                        CartDetail::where('ProductID', $value)->where('UserID', $userid)->update(['Quantity' => $currQty]);

                        $cartDetail = CartDetail::where('ProductID', $value)->where('UserID', $userid)->first();

                        array_push($cartDetails, $cartDetail);
                        $isOn = false;
                    }
                }

                if($key == 'productID_'.$i){
                    $i++;
                }

            }
            return $cartDetails;
    }

    function validateOrderMultipleProduct($cartDetails){

            if(empty($cartDetails)){
               return 'empty';
            }

           return $this->checkDetailsQuantity($cartDetails);
    }

    function getProduct($productid){
        $product = Product::where('ProductID', $productid)->first();
        return $product;
    }

    function validateOrderSingleProduct($request, $product){

        $rules = [
            'inputQuantity' => 'required|gt:0',
        ];

        $validator = Validator::make($request->all(), $rules);

        if($validator->fails()){
            return $validator;
        }

        if($product->ProductStock < $request->inputQuantity){
            $data = [
                'quantity' => null
            ];
            $validatorQuantity = Validator::make($data, ['quantity' => 'required'], ['quantity.required' => 'Input Product is more than stock!']);

            return $validatorQuantity;
        }

        return null;
    }

    function calCartDetailsPrice($cartDetails){
        $total = 0;
        foreach($cartDetails as $cd){
            $total += $cd->product->ProductPrice * $cd->Quantity;
        }
        return $total;
    }

    public function openTransactionHistory($userid){

        $transactions = Transaction::where('UserID', $userid)->paginate(2);

        return view('Page.TransactionHistoryPage', compact('userid', 'transactions'));
    }

    public function openOrder(Request $request, $userid){

        $cartDetails = [];
        $product = null;
        $quantity = 0;

        $totalPrice = 0;

        if($request->productid !== null){

            $productid = $request->productid;

            $product = $this->getProduct($productid);
            $quantity = $request->inputQuantity;

            $validator = $this->validateOrderSingleProduct($request, $product);

            if($validator !== null){
                return redirect()->back()->withErrors($validator);
            }

            $totalPrice = $product->ProductPrice * $quantity;

        } else{

            $data = $request->except('_token');

            $cartDetails = $this->getCartDetails($data, $userid);

            $validator = $this->validateOrderMultipleProduct($cartDetails);

            if($validator === 'empty'){
                $data = [
                    'selected' => null
                ];
                $validatorEmpty = Validator::make($data, ['selected' => 'required'], ['selected.required' => 'You are not selecting any products!']);

                return redirect()->back()->withErrors($validatorEmpty);
            }

            if($validator !== null){
                return redirect()->back()->withErrors($validator);
            }

            $totalPrice = $this->calCartDetailsPrice($cartDetails);
        }

        $user = User::where('UserID', $userid)->first();
        $errorMsg = "";

        return view('Page.OrderPage', compact('user', 'userid', 'product', 'quantity', 'cartDetails', 'totalPrice', 'errorMsg'));

    }

    public function updateProductStock($productid, $quantity){
        $product = Product::where('ProductID', $productid)->first();
        $updateStock = $product->ProductStock - $quantity;

        Product::where('ProductID', $productid)->update(['ProductStock' => $updateStock]);
    }

    public function createTransaction(Request $request, $userid){

        $validator = Validator::make($request->all(),[
            'inputOrderAddress' => 'required'
        ]);

        if($validator->fails()){
            $product = null;
            $quantity = 0;
            $cartDetails = [];
            $totalPrice = 0;

            if($request->productid !== null){
                $product = Product::where('ProductID', $request->productid)->first();
                $quantity = $request->quantity;

                $totalPrice = $product->ProductPrice * $quantity;
            } else {
                $data = $request->except(['_token', 'inputOrderAddress']);
                foreach($data as $key => $value){
                    $cartDetail = CartDetail::where('ProductID', $value)->where('UserID', $userid)->first();
                    array_push($cartDetails, $cartDetail);

                    $totalPrice = $this->calCartDetailsPrice($cartDetails);
                }
            }

            $user = User::where('UserID', $userid)->first();

            $errorMsg = 'Please input the Order Address';
            return view('Page.OrderPage', compact('user', 'userid', 'product', 'quantity', 'cartDetails', 'totalPrice', 'errorMsg'));
        }

        $transaction = new Transaction;
        $transaction->UserID = $userid;
        $transaction->TransactionDate = Carbon::now();
        $transaction->TransactionAddress = $request->inputOrderAddress;

        $transaction->save();

        if($request->productid !== null){
            $transactionDetail = new TransactionDetail;
            $transactionDetail->TransactionID = $transaction->TransactionID;
            $transactionDetail->ProductID = $request->productid;
            $transactionDetail->Quantity = $request->quantity;
            $transactionDetail->save();

            $this->updateProductStock($request->productid, $request->quantity);

        } else{
            $data = $request->except(['_token', 'inputOrderAddress']);
            foreach($data as $key => $value){
                $cartDetail = CartDetail::where('ProductID', $value)->where('UserID', $userid)->first();

                $transactionDetail = new TransactionDetail;

                $transactionDetail->TransactionID = $transaction->TransactionID;
                $transactionDetail->ProductID = $cartDetail->ProductID;
                $transactionDetail->Quantity = $cartDetail->Quantity;
                $transactionDetail->save();

                $this->updateProductStock($cartDetail->ProductID, $cartDetail->Quantity);

                CartDetail::where('ProductID', $value)->where('UserID', $userid)->delete();
            }
        }

        return redirect('/tokojedia/'.$userid.'/home');

    }

}
