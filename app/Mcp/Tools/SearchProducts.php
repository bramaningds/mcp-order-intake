<?php

namespace App\Mcp\Tools;

use App\Models\Product;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('search_products')]
#[Description('Mencari produk berdasarkan kata kunci nama produk. Mengembalikan maksimal 20 produk beserta ID, nama, dan harga dalam Rupiah. Tanpa kata kunci, mengembalikan produk yang tersedia paling awal.')]
class SearchProducts extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'keyword' => ['nullable', 'string', 'max:100'],
        ], [
            'keyword.string' => 'Kata kunci harus berupa teks.',
            'keyword.max' => 'Kata kunci maksimal 100 karakter.',
        ]);

        $keyword = trim((string) ($validated['keyword'] ?? ''));

        $products = Product::query()
            ->select(['id', 'name', 'price'])
            ->when($keyword !== '', fn ($query) => $query->where('name', 'like', '%'.$keyword.'%'))
            ->orderBy('name')
            ->orderBy('id')
            ->limit(20)
            ->get();

        return Response::json([
            'keyword' => $keyword !== '' ? $keyword : null,
            'count' => $products->count(),
            'products' => $products->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
            ])->values()->all(),
        ]);
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'keyword' => $schema->string()
                ->description('Kata kunci nama produk. Opsional; kosongkan untuk melihat produk yang tersedia.')
                ->max(100),
        ];
    }
}
