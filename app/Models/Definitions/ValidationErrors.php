<?php

namespace App\Models\Definitions;


/**
 * @OA\Schema (
 *     schema="ValidationErrors",
 *     @OA\Property(property="status", type="string", example="error"),
 *     @OA\Property(property="errors", type="array",
 *         @OA\Items(
 *             @OA\Property(property="field11", type="array",
 *                 @OA\Items(type="string", example="errorMessage1")
 *             ),
 *             @OA\Property(property="field12", type="array",
 *                 @OA\Items(type="string", example="errorMessage1")
 *             )
 *        ),
 *     )
 * )
 */
class ValidationErrors
{

}
