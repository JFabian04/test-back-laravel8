<?php

namespace App\Docs;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="Currency",
 *     type="object",
 *     description="Divisa",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="code", type="string", example="USD"),
 *     @OA\Property(property="name", type="string", example="Dólar estadounidense")
 * )
 *
 * @OA\Schema(
 *     schema="ProductPrice",
 *     type="object",
 *     description="Registro de precio de producto",
 *     required={"id","product_id","currency_id","price"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="product_id", type="integer", example=10),
 *     @OA\Property(property="currency_id", type="integer", example=1),
 *     @OA\Property(property="price", type="number", format="float", example=1500.50),
 *     @OA\Property(property="currency", ref="#/components/schemas/Currency")
 * )
 */
class ProductPriceDoc {}
