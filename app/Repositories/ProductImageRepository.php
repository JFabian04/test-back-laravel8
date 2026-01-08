<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Guid\Guid;

class ProductImageRepository
{
	public function store(int $productId, UploadedFile $file, bool $isMain = false)
	{
		try {
			$product = Product::find($productId);
			if (! $product) {
				return ['status' => false, 'error' => 'No se encontró el producto.', 'code' => 404];
			}

			if ($isMain) {
				ProductImage::where('product_id', $product->id)->update(['is_main' => false]);
			}

			$imageName = (string) Guid::uuid4() . '.' . $file->getClientOriginalExtension();
			$imagePath = $file->storeAs('image_file/' . $product->id, $imageName, 'public');

			if (! Storage::disk('public')->exists($imagePath)) {
				return ['status' => false, 'error' => 'Error al guardar la imagen.', 'code' => 500];
			}

			$productImage = ProductImage::create([
				'product_id' => $product->id,
				'image_path' => $imagePath,
				'is_main' => $isMain
			]);

			return ['status' => true, 'product_image' => $productImage];
		} catch (\Exception $e) {
			Log::error('Error procesando la imagen en repositorio: ' . $e->getMessage());
			return ['status' => false, 'error' => 'Error procesando la imagen. ' . $e->getMessage(), 'code' => 500];
		}
	}

	public function delete(int $id)
	{
		try {
			$productImage = ProductImage::find($id);
			if (! $productImage) {
				return ['status' => false, 'error' => 'Imagen no encontrada.', 'code' => 404];
			}

			if (Storage::disk('public')->exists($productImage->image_path)) {
				Storage::disk('public')->delete($productImage->image_path);
			}

			$productImage->delete();

			return ['status' => true];
		} catch (\Exception $e) {
			Log::error('Error al eliminar la imagen en repositorio: ' . $e->getMessage());
			return ['status' => false, 'error' => 'Hubo un problema al eliminar la imagen. ' . $e->getMessage(), 'code' => 500];
		}
	}
}
