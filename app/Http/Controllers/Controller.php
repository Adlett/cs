<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;


/**
 * @OA\PathItem(path="/api")
 */

/**
 * @OA\Swagger(
 *     schemes={"http","https"},
 *     host=API_HOST,
 *     basePath="/",
@OA\SecurityScheme(
 *         securityScheme="Bearer",
 *         type="apiKey",
 *         name="Authorization",
 *         in="header"
 *     ),
 *     @OA\Info(
 *         version="2.0.2",
 *         title="API модуля продаж",
 *         description="Api description...",
 *         termsOfService="",
 *         @OA\Contact(
 *             email="contact@mysite.com"
 *         ),
 *         @OA\License(
 *             name="Private License",
 *             url="URL to the license"
 *         )
 *     ),
 *     @OA\ExternalDocumentation(
 *         description="Find out more about my website",
 *         url="http..."
 *     )
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
