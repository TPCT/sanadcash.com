<?php

namespace App\Http\Controllers;

use App\Models\Dropdown;
use App\Models\Product;
use App\Models\ProductFeature;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Request $request, $locale, Product $product)
    {
        $bottom_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('products-bottom-section')
            ->first()
            ?->blocks()->first();

        return $this->view('Products.show', [
            'product' => $product,
            'bottom_section' => $bottom_section
        ]);
    }

    public function feature(Request $request, $locale, Product $product, ProductFeature $feature){
        $bottom_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('products-inner-bottom-section')
            ->first()
            ?->blocks()->first();

        return $this->view('Products.features', [
            'product' => $product,
            'feature' => $feature,
            'bottom_section' => $bottom_section
        ]);
    }
}
