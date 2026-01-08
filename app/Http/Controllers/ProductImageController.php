<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\ProductImageRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class ProductImageController extends Controller
{

    protected $productImageRepository;

    public function __construct(ProductImageRepository $productImageRepository)
    {
        $this->productImageRepository = $productImageRepository;
    }

    // Almacenar imagen del producto, Requiere la imagen en Base64 y el id del producto (formData)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'product_id' => 'required|exists:products,id'
            ]);

            $isMain = filter_var($request->is_main, FILTER_VALIDATE_BOOLEAN);
            $file = $request->file('image');

            $result = $this->productImageRepository->store($request->product_id, $file, $isMain);

            if (! $result['status']) {
                return response()->json(['error' => $result['error']], $result['code'] ?? 500);
            }

            return response()->json(['message' => 'Imagen cargada con éxito.'], 201);
        } catch (\Exception $e) {
            Log::error("Error procesando la imagen: " . $e->getMessage());
            return response()->json(['error' => 'Error procesando la imagen. ' . $e->getMessage()], 500);
        }
    }

    // Eliminar una imagen de la carpeta image_file y de la BD.
    public function destroy($id)
    {
        try {
            $result = $this->productImageRepository->delete($id);

            if (! $result['status']) {
                return response()->json(['error' => $result['error']], $result['code'] ?? 500);
            }

            return response()->json(['message' => 'Imagen eliminada con éxito.'], 200);
        } catch (\Exception $e) {
            Log::error('Error al eliminar la imagen: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json(['error' => 'Hubo un problema al eliminar la imagen. Por favor intente nuevamente más tarde. ' . $e->getMessage()], 500);
        }
    }
}
