<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Repositories\ProductRepository;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;



class ProductController extends Controller
{

    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    // Listar todos los productos
    public function index()
    {
        try {
            $products = $this->productRepository->all();
            return response()->json($products);
        } catch (QueryException $e) {
            Log::error("Error al obtener productos: " . $e->getMessage());
            return response()->json(['error' => 'Error al obtener productos'], 500);
        }
    }

    // Crea un producto
    public function store(ProductRequest $request)
    {
        try {
            $result = $this->productRepository->create($request->all());
            if (! $result['status']) {
                return response()->json(['error' => $result['error']], $result['code'] ?? 500);
            }
            return response()->json(['status' => true, 'message' => 'Producto registrado correctamente.'], 201);
        } catch (QueryException $e) {
            Log::error("Error al crear el producto: " . $e->getMessage());
            return response()->json(['error' => 'Error al crear el producto'], 500);
        } catch (\Exception $e) {
            Log::error("Error en la solicitud: " . $e->getMessage());
            return response()->json(['error' => 'Error en la solicitud'], 400);
        }
    }

    // Lista la info de un producto especifico. (Param ID del producto)
    public function show($id)
    {
        try {
            $product = $this->productRepository->findWithRelations($id);

            if (! $product) {
                return response()->json(['error' => 'Producto no encontrado'], 404);
            }

            return response()->json($product);
        } catch (QueryException $e) {
            Log::error("Error al obtener producto con ID $id: " . $e->getMessage());
            return response()->json(['error' => 'Error al obtener producto'], 500);
        }
    }

    // Actualiza la información de un producto especifico. (Param ID de la producto)
    public function update(ProductRequest $request, $id)
    {
        try {
            $result = $this->productRepository->update($id, $request->all());
            if (! $result['status']) {
                return response()->json(['error' => $result['error']], $result['code'] ?? 500);
            }
            return response()->json(['status' => true, 'message' => 'Producto actualizado correctamente.'], 201);
        } catch (QueryException $e) {
            Log::error("Error al actualizar producto con ID $id: " . $e->getMessage());
            return response()->json(['error' => 'Error al actualizar producto'], 500);
        }
    }

    // Actualizar el estado del producto. (Param ID del producto)
    public function updateStatus($id)
    {
        try {
            $result = $this->productRepository->toggleStatus($id);
            if (! $result['status']) {
                return response()->json(['error' => $result['error']], $result['code'] ?? 500);
            }
            $product = $result['product'];
            return response()->json(['message' => 'Estado del producto: ' . (!$product->status ? 'Inactivo' : 'Activo')]);
        } catch (QueryException $e) {
            Log::error("Error al cambiar estado del producto con ID $id: " . $e->getMessage());
            return response()->json(['error' => 'Error al cambiar estado del producto. ' . $e->getMessage()], 500);
        }
    }

    // Obtener lista de precios de un producto
    public function prices($id)
    {
        try {
            $prices = $this->productRepository->prices($id);
            return response()->json($prices);
        } catch (QueryException $e) {
            Log::error("Error al obtener precios del producto ID $id: " . $e->getMessage());
            return response()->json(['error' => 'Error al obtener precios'], 500);
        }
    }

    // Crear un precio para un producto
    public function addPrice(Request $request, $id)
    {
        $data = $request->validate([
            'currency_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            $result = $this->productRepository->addPrice($id, $data);
            if (! $result['status']) {
                return response()->json(['error' => $result['error']], $result['code'] ?? 500);
            }
            return response()->json(['status' => true, 'price' => $result['price']], 201);
        } catch (QueryException $e) {
            Log::error("Error creando precio para producto ID $id: " . $e->getMessage());
            return response()->json(['error' => 'Error al crear precio'], 500);
        }
    }

    // Obtener precio convertido del producto en una divisa objetivo
    public function price(Request $request, $id)
    {
        $data = $request->validate([
            'currency_id' => 'nullable|integer',
        ]);

        $currencyId = $data['currency_id'] ?? null;

        $result = $this->productRepository->getPriceInCurrency($id, $currencyId);

        if (! $result['status']) {
            return response()->json(['error' => $result['error']], $result['code'] ?? 500);
        }

        return response()->json(['price' => $result['price'], 'currency' => $result['currency']]);
    }
}
