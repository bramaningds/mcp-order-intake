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

#[Name('get_product')]
#[Description('Mengambil detail satu produk berdasarkan ID, termasuk nama dan harga dalam Rupiah.')]
class GetProduct extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'ID produk wajib diisi.',
            'product_id.integer' => 'ID produk harus berupa bilangan bulat.',
            'product_id.min' => 'ID produk tidak valid.',
        ]);

        $product = Product::query()->find((int) $validated['product_id']);

        if (! $product instanceof Product) {
            return Response::error('Produk dengan ID '.$validated['product_id'].' tidak ditemukan.');
        }

        return Response::json([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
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
            'product_id' => $schema->integer()
                ->description('ID produk yang ingin dilihat detailnya.')
                ->min(1)
                ->required(),
        ];
    }
}
