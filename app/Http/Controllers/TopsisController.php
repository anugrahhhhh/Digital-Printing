<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Criteria;
use App\Models\TopsisResult;
use App\Models\ProductSpecification;
use App\Services\TopsisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopsisController extends Controller
{
    protected $topsisService;

    public function __construct(TopsisService $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    /**
     * Show the recommendation page (Global).
     */
    public function index()
    {
        $categories = Category::all();
        $criterias = Criteria::all();
        
        return view('pages.public.rekomendasi', compact('categories', 'criterias'));
    }

    /**
     * Get subcategories for a parent category.
     */
    public function getSubCategories($parentId)
    {
        $subcategories = Category::where('parent_id', $parentId)->get();
        return response()->json($subcategories);
    }

    /**
     * Get products for a category.
     */
    public function getProducts($categoryId)
    {
        $products = Product::where('category_id', $categoryId)->get();
        return response()->json($products);
    }

    /**
     * Get criteria ranges (min/max) for a category or product.
     */
    public function getCriteriaRanges($categoryId)
    {
        // Get products in this category and all its sub-categories
        $categoryIds = Category::where('id', $categoryId)
            ->orWhere('parent_id', $categoryId)
            ->pluck('id');
            
        $productIds = Product::whereIn('category_id', $categoryIds)->pluck('id');
        
        $specifications = ProductSpecification::whereIn('product_id', $productIds)->get();

        if ($specifications->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Tidak ada produk dalam kategori ini']);
        }

        $minPrice = $specifications->min('harga');
        $maxPrice = $specifications->max('harga');
        $avgPrice = $specifications->avg('harga');

        $ranges = [];
        $criteriaCols = ['harga', 'kualitas_warna', 'daya_tahan', 'tekstur_bahan', 'ukuran_cetak'];

        foreach ($criteriaCols as $col) {
            $ranges[$col] = [
                'min' => $specifications->min($col),
                'max' => $specifications->max($col),
            ];
        }

        // Always provide 3 buckets so users can set their preference (weight)
        // Even if prices are same, the weight still affects TOPSIS results relative to other criteria
        if ($minPrice == $maxPrice) {
            $priceBuckets = [
                ['label' => 'Harga Termurah (Prioritas Budget)', 'min' => $minPrice, 'max' => $maxPrice, 'weight' => 5],
                ['label' => 'Harga Standar (Keseimbangan)', 'min' => $minPrice, 'max' => $maxPrice, 'weight' => 3],
                ['label' => 'Kualitas Premium (Prioritas Hasil)', 'min' => $minPrice, 'max' => $maxPrice, 'weight' => 1],
            ];
        } else {
            $priceBuckets = [
                ['label' => 'Harga Termurah', 'min' => $minPrice, 'max' => ($minPrice + $avgPrice) / 2, 'weight' => 5],
                ['label' => 'Harga Menengah', 'min' => ($minPrice + $avgPrice) / 2, 'max' => ($avgPrice + $maxPrice) / 2, 'weight' => 3],
                ['label' => 'Kualitas Premium', 'min' => ($avgPrice + $maxPrice) / 2, 'max' => $maxPrice, 'weight' => 1],
            ];
        }

        return response()->json([
            'success' => true,
            'ranges' => $ranges,
            'price_buckets' => $priceBuckets
        ]);
    }

    /**
     * Handle TOPSIS calculation.
     */
    public function calculate(Request $request, $id)
    {
        // $id can be either productId or categoryId depending on the context
        // In our complex flow, we'll try to get all specifications relevant to the selection
        try {
            $request->validate([
                'weights' => 'required|array',
                'type' => 'required|in:product,category',
            ]);

            if ($request->type === 'product') {
                $specifications = ProductSpecification::where('product_id', $id)->get();
            } else {
                $categoryIds = Category::where('id', $id)
                    ->orWhere('parent_id', $id)
                    ->pluck('id');
                $productIds = Product::whereIn('category_id', $categoryIds)->pluck('id');
                $specifications = ProductSpecification::whereIn('product_id', $productIds)->get();
            }
            
            if ($specifications->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ditemukan spesifikasi untuk pilihan ini.'
                ], 422);
            }

            $criterias = Criteria::all();
            $rawWeights = $request->weights;
            $weights = [];

            foreach ($criterias as $criteria) {
                $weights[$criteria->id] = isset($rawWeights[$criteria->id]) && is_numeric($rawWeights[$criteria->id])
                    ? (float)$rawWeights[$criteria->id]
                    : 3.0;
            }

            $results = $this->topsisService->calculate($specifications, $weights, $criterias);

            // Optional: Save results for authenticated users
            if (Auth::check() && $results->isNotEmpty()) {
                foreach ($results->take(5) as $index => $res) {
                    try {
                        TopsisResult::updateOrCreate(
                            [
                                'user_id' => Auth::id(),
                                'product_specification_id' => $res['specification_id'],
                            ],
                            [
                                'preference_value' => $res['preference_value'],
                                'rank' => $index + 1,
                                'calculated_at' => now(),
                            ]
                        );
                    } catch (\Exception $e) {
                        \Log::error('Gagal menyimpan hasil TOPSIS: ' . $e->getMessage());
                    }
                }
            }

            // Transform results to include more details for frontend
            $formattedResults = $results->map(function($res) {
                $spec = ProductSpecification::with('product.category')->find($res['specification_id']);
                return [
                    'preference_value' => round($res['preference_value'] * 100, 2),
                    'specification' => $spec,
                    'product_name' => $spec->product->name,
                    'category_name' => $spec->product->category->name,
                    'image' => $spec->product->image_url,
                    'description' => $spec->description,
                    'details' => [
                        'Harga' => 'Rp ' . number_format($spec->harga, 0, ',', '.'),
                        'Kualitas' => $spec->kualitas_warna . '/5',
                        'Daya Tahan' => $spec->daya_tahan . '/5',
                        'Tekstur' => $spec->tekstur_bahan . '/5',
                        'Ukuran' => $spec->ukuran_cetak . ' m²'
                    ]
                ];
            });

            return response()->json([
                'success' => true,
                'results' => $formattedResults
            ]);

        } catch (\Exception $e) {
            \Log::error('TOPSIS Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
