<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Divisa;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class ProductRepository
{
	public function all()
	{
		return Product::with('images:id,product_id,image_path,is_main')->get();
	}

	public function create(array $data)
	{
		try {
			$product = Product::create($data);
			return ['status' => true, 'product' => $product];
		} catch (QueryException $e) {
			Log::error('Error creando producto en repositorio: ' . $e->getMessage());
			return ['status' => false, 'error' => 'Error al crear el producto. ' . $e->getMessage(), 'code' => 500];
		}
	}

	public function findWithRelations($id)
	{
		return Product::with(['images:id,product_id,image_path,is_main','prices'])->find($id);
	}

	public function find($id)
	{
		return Product::find($id);
	}

	public function update($id, array $data)
	{
		try {
			$product = $this->find($id);
			if (! $product) {
				return ['status' => false, 'error' => 'Producto no encontrado', 'code' => 404];
			}
			$product->update($data);
			return ['status' => true, 'product' => $product];
		} catch (QueryException $e) {
			Log::error('Error actualizando producto en repositorio ID ' . $id . ': ' . $e->getMessage());
			return ['status' => false, 'error' => 'Error al actualizar el producto. ' . $e->getMessage(), 'code' => 500];
		}
	}

	public function toggleStatus($id)
	{
		try {
			$product = $this->find($id);
			if (! $product) {
				return ['status' => false, 'error' => 'Producto no encontrado', 'code' => 404];
			}
			$product->update(['status' => ! $product->status]);
			return ['status' => true, 'product' => $product];
		} catch (QueryException $e) {
			Log::error('Error cambiando estado del producto en repositorio ID ' . $id . ': ' . $e->getMessage());
			return ['status' => false, 'error' => 'Error al cambiar estado del producto. ' . $e->getMessage(), 'code' => 500];
		}
	}

	public function prices($productId)
	{
		return ProductPrice::where('product_id', $productId)->with('divisa')->get();
	}

	public function addPrice($productId, array $data)
	{
		try {
			// Ensure product exists
			$product = Product::find($productId);
			if (! $product) {
				return ['status' => false, 'error' => 'Producto no encontrado', 'code' => 404];
			}

			$data['product_id'] = $productId;
			$price = ProductPrice::create($data);
			return ['status' => true, 'price' => $price];
		} catch (QueryException $e) {
			Log::error('Error creando precio en repositorio para producto ID ' . $productId . ': ' . $e->getMessage());
			return ['status' => false, 'error' => 'Error al crear el precio. ' . $e->getMessage(), 'code' => 500];
		}
	}

	/**
	 * Obtener precio de producto en una divisa objetivo.
	 * Lógica: si existe ProductPrice explícito, usarlo; si no, convertir desde la divisa base del producto.
	 * Retorna array con keys: status, price, currency (Divisa model), error (opcional)
	 */
	public function getPriceInCurrency($productId, $targetCurrencyId = null)
	{
		$product = $this->findWithRelations($productId);
		if (! $product) {
			return ['status' => false, 'error' => 'Producto no encontrado', 'code' => 404];
		}

		// If no target provided, use product's currency_id or default to first divisa
		if (! $targetCurrencyId) {
			$targetCurrencyId = $product->currency_id;
		}

		// Try explicit product price
		$pp = ProductPrice::where('product_id', $productId)->where('currency_id', $targetCurrencyId)->first();
		if ($pp) {
			return ['status' => true, 'price' => (float) $pp->price, 'currency' => $pp->divisa];
		}

		// Need to convert from base
		$baseCurrency = null;
		if ($product->currency_id) {
			$baseCurrency = Divisa::find($product->currency_id);
		}
		if (! $baseCurrency) {
			// fallback to system base (exchange_rate = 1)
			$baseCurrency = Divisa::where('exchange_rate', 1)->first();
		}

		$targetCurrency = Divisa::find($targetCurrencyId);
		if (! $targetCurrency) {
			return ['status' => false, 'error' => 'Divisa objetivo no encontrada', 'code' => 404];
		}

		$priceBase = (float) $product->price;
		// conversion: price_target = price_base * (exchange_rate_target / exchange_rate_base)
		$converted = $priceBase * ($targetCurrency->exchange_rate / $baseCurrency->exchange_rate);
		// round to 2 decimals for presentation
		$converted = round($converted, 2);

		return ['status' => true, 'price' => $converted, 'currency' => $targetCurrency];
	}
}
