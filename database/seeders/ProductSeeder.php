<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('products')->insert([
            'ShopID' => 2,
            'ProductName' => 'Samsung Galaxy A13',
            'ProductDescription' => 'Starting from IDR 138,833/mo. Financial Calculator, Quad Camera 50MP, Octa-Core Processor, RAM up to 6GB + RAM Plus up to 6GB, Awesome Battery 5000mAh last up to 2 days, 6.6inch FHD+ PLS Infinity-V',
            'ProductPrice' => 13500000,
            'ProductImageUrl' => 'images/ProductImage_Samsung Galaxy A13.png',
            'ProductStock' => 20
        ]);

        DB::table('products')->insert([
            'ShopID' => 2,
            'ProductName' => 'Monitor Philips 4k',
            'ProductDescription' => 'Products with electrical plugs are designed for use in the US. Outlets and voltage differ internationally and this product may require an adapter or converter for use in your destination.',
            'ProductPrice' => 12000000,
            'ProductImageUrl' => 'images/ProductImage_Monitor LCD Ultra HD 4K Philips.png',
            'ProductStock' => 5
        ]);

        DB::table('products')->insert([
            'ShopID' => 2,
            'ProductName' => 'Keyboard Hyper X Alloy',
            'ProductDescription' => 'This product is in "Excellent condition". The screen and body show no signs of cosmetic damage visible from 12 inches away.',
            'ProductPrice' => 3500000,
            'ProductImageUrl' => 'images/ProductImage_hyperX Alloy.png',
            'ProductStock' => 12
        ]);

        DB::table('products')->insert([
            'ShopID' => 2,
            'ProductName' => 'Headset Bengo G9000',
            'ProductDescription' => 'Support PlayStation 4, New Xbox One, PC, Nintendo 3DS, Laptop, PSP, Tablet, iPad, Computer, Mobile Phone.',
            'ProductPrice' => 3199999,
            'ProductImageUrl' => 'images/ProductImage_Bengo G9000.jfif',
            'ProductStock' => 15
        ]);

        DB::table('products')->insert([
            'ShopID' => 1,
            'ProductName' => 'ACOME Phone Holder',
            'ProductDescription' => 'Acome AH02 is a stand for Android or iPhone phones that can be adjusted in height. The height can be adjusted from 13.4 - 18.7 cm.',
            'ProductPrice' => 49999,
            'ProductImageUrl' => 'images/ProductImage_Acome Phone Holder.jpg',
            'ProductStock' => 10
        ]);

        DB::table('products')->insert([
            'ShopID' => 1,
            'ProductName' => 'Cute Cat Iphone Casing',
            'ProductDescription' => 'phone case with makeup mirror, cute cat pattern, frosted TPU feel, and translucent white The estimated delivery time for this product is 7-9 days.',
            'ProductPrice' => 200000,
            'ProductImageUrl' => 'images/ProductImage_Cat iPhone Casing.jfif',
            'ProductStock' => 25
        ]);

        DB::table('products')->insert([
            'ShopID' => 1,
            'ProductName' => 'Nice Portable Smartphone Tripod',
            'ProductDescription' => 'Our newest batch of smartphone Tripod Cellphone Tripod for Phone Tripod for Phone Tripie for Phone Portable Stand Holder Selfie Picture',
            'ProductPrice' => 179999,
            'ProductImageUrl' => 'images/ProductImage_Portable Smartphone Tripod.png',
            'ProductStock' => 27
        ]);

        DB::table('products')->insert([
            'ShopID' => 1,
            'ProductName' => 'Cimahi Tempered Glass Screen Protector',
            'ProductDescription' => 'Tempered glass / anti-scratch glass is the best protection for cellphones, because 0.3mm thick tempered glass can protect 100% of scratches from sharp objects compared to plastic anti-scratch.',
            'ProductPrice' => 325000,
            'ProductImageUrl' => 'images/ProductImage_Cimahi Tempered Glass Screen Protector.jpg',
            'ProductStock' => 17
        ]);

        DB::table('products')->insert([
            'ShopID' => 1,
            'ProductName' => 'Ibox 2nd Gen Pencil',
            'ProductDescription' => 'Apple Pencil, Lightning adapter, extra tip and USB-C to Apple Pencil Adapter.',
            'ProductPrice' => 799999,
            'ProductImageUrl' => 'images/ProductImage_ibox 2nd Gen Pencil.png',
            'ProductStock' => 3
        ]);

        DB::table('products')->insert([
            'ShopID' => 1,
            'ProductName' => 'Charger Cable Type C Xiaomi',
            'ProductDescription' => 'Xiaomi USB Cable USB-C Cable 1M This Xiaomi Cable comes with a USB A to Type C connector that you can use on new model devices.',
            'ProductPrice' => 150000,
            'ProductImageUrl' => 'images/ProductImage_Cable_Charger Type_C_Xiomi.jpg',
            'ProductStock' => 23
        ]);

        DB::table('products')->insert([
            'ShopID' => 2,
            'ProductName' => 'Mouse Logitech G Pro',
            'ProductDescription' => 'G Pro Gaming Mouse is the result of two years of work with professional esports gamers, combing advanced technologies in an ultra-lightweight design',
            'ProductPrice' => 200000,
            'ProductImageUrl' => 'images/ProductImage_Logitech G Pro .jpg',
            'ProductStock' => 12
        ]);

    }
}
