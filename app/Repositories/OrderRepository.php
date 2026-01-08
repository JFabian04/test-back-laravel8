<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderRepository
{
	public function all()
	{
		return Order::with(['user:id,name,email', 'products:id,name,price'])->get();
	}

	public function create(array $data, array $productsData, OrderService $orderService)
	{
		try {
			DB::beginTransaction();

			$order = Order::create($data);

			$stockUpdate = $orderService->updateProductStock($productsData);

			if (! $stockUpdate['status']) {
				DB::rollBack();
				return ['status' => false, 'error' => $stockUpdate['error'], 'code' => $stockUpdate['code'] ?? 500];
			}

			$products = [];
			foreach ($productsData as $productData) {
				$productId = $productData['product_id'] ?? $productData['id'] ?? null;
				$product = Product::find($productId);

				if (! $product) {
					DB::rollBack();
					return ['status' => false, 'error' => 'Producto no encontrado', 'code' => 404];
				}

				$products[$productId] = ['quantity' => $productData['quantity'], 'price' => $product->price];
			}

			$order->products()->attach($products);

			DB::commit();

			return ['status' => true, 'order' => $order];
		} catch (QueryException $e) {
			DB::rollBack();
			Log::error("Error creando la orden en repositorio: " . $e->getMessage());
			return ['status' => false, 'error' => 'Error creando la orden. ' . $e->getMessage(), 'code' => 500];
		}
	}

	public function findWithRelations($id)
	{
		return Order::with(['user:id,name,email', 'products:id,name,price'])->find($id);
	}

	public function find($id)
	{
		return Order::find($id);
	}

	public function delete($id)
	{
		try {
			$order = $this->find($id);
			if (! $order) {
				return ['status' => false, 'error' => 'No se encontró la orden.', 'code' => 404];
			}
			$order->products()->detach();
			$order->delete();
			return ['status' => true];
		} catch (QueryException $e) {
			Log::error("Error eliminado la orden en repositorio ID $id: " . $e->getMessage());
			return ['status' => false, 'error' => 'Error eliminando la order. ' . $e->getMessage(), 'code' => 500];
		}
	}

	public function updateStatus($id, $status)
	{
		try {
			$order = $this->find($id);
			if (! $order) {
				return ['status' => false, 'error' => 'No se encontró la orden.', 'code' => 404];
			}
			$order->status = $status;
			$order->save();
			return ['status' => true];
		} catch (QueryException $e) {
			Log::error("Error cambiando el estado de la orden en repositorio: " . $e->getMessage());
			return ['status' => false, 'error' => 'Error cambiando el estado de la orden. ' . $e->getMessage(), 'code' => 500];
		}
	}

	public function getBetweenDates($start, $end)
	{
		return Order::with('user:id,name,email')->whereBetween('created_at', [$start, $end])->get();
	}
}
