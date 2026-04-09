<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class OpenApiController extends BaseController
{
    /**
     * Return OpenAPI 3.0 specification for the API.
     */
    public function spec(): JsonResponse
    {
        // Use current request origin (with port) to avoid "Load failed" in Swagger UI
        $baseUrl = rtrim(url('/'), '/');

        $spec = [
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'Garage Inventory API',
                'version' => '1.0.0',
                'description' => 'Session + CSRF protected API (Laravel + Vue SPA).',
            ],
            'servers' => [
                ['url' => $baseUrl],
            ],
            'components' => $this->getComponents(),
            'paths' => $this->getPaths(),
        ];

        return response()->json($spec);
    }

    /**
     * Render Swagger UI documentation page.
     */
    public function docs(): Response
    {
        $specUrl = url('/openapi.json');
        
        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Garage Inventory API Docs</title>
  <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css" />
</head>
<body>
  <div id="swagger-ui"></div>
  <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
  <script>
    // Helper to read cookie by name
    function getCookie(name) {
      const match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/([\\.$?*|{}()\\[\\]\\\\\\/\\+^])/g, '\\\\$1') + '=([^;]*)'));
      return match ? decodeURIComponent(match[1]) : null;
    }

    // Ensure CSRF cookie exists (Laravel sets XSRF-TOKEN on first GET)
    async function ensureCsrfCookie() {
      if (!getCookie('XSRF-TOKEN')) {
        try {
          await fetch('/', { credentials: 'include' });
        } catch (e) {
          // ignore
        }
      }
    }

    window.onload = async () => {
      await ensureCsrfCookie();

      window.ui = SwaggerUIBundle({
        url: '{$specUrl}',
        dom_id: '#swagger-ui',
        presets: [SwaggerUIBundle.presets.apis],
        layout: "BaseLayout",
        // Always send cookies (session + csrf) with requests
        withCredentials: true,
        // Interceptor to add CSRF header from cookie for non-GET
        requestInterceptor: async (req) => {
          req.credentials = 'include';
          // Re-ensure CSRF cookie if missing (e.g., after manual cookie clear)
          if (!getCookie('XSRF-TOKEN')) {
            try { await ensureCsrfCookie(); } catch (e) {}
          }
          const token = getCookie('XSRF-TOKEN');
          if (token && req.method && req.method.toUpperCase() !== 'GET') {
            req.headers['X-XSRF-TOKEN'] = token;
          }
          return req;
        },
        // Keep "Authorize" (if used) across reloads
        persistAuthorization: true
      });
    };
  </script>
</body>
</html>
HTML;

        return response($html);
    }

    /**
     * Get OpenAPI components (schemas, security schemes).
     */
    private function getComponents(): array
    {
        return [
            'securitySchemes' => [
                'cookieAuth' => [
                    'type' => 'apiKey',
                    'in' => 'cookie',
                    'name' => config('session.cookie', 'laravel_session'),
                ],
                'xsrfToken' => [
                    'type' => 'apiKey',
                    'in' => 'header',
                    'name' => 'X-XSRF-TOKEN',
                ],
            ],
            'schemas' => [
                'User' => [
                    'type' => 'object',
                    'properties' => [
                        'id' => ['type' => 'integer'],
                        'name' => ['type' => 'string'],
                        'username' => ['type' => 'string'],
                    ],
                    'required' => ['id', 'name', 'username'],
                ],
                'Car' => [
                    'type' => 'object',
                    'properties' => [
                        'id' => ['type' => 'integer'],
                        'name' => ['type' => 'string'],
                        'registration_number' => ['type' => 'string', 'nullable' => true],
                        'is_registered' => ['type' => 'boolean'],
                        'parts_count' => ['type' => 'integer', 'nullable' => true],
                    ],
                    'required' => ['id', 'name', 'is_registered'],
                ],
                'Part' => [
                    'type' => 'object',
                    'properties' => [
                        'id' => ['type' => 'integer'],
                        'name' => ['type' => 'string'],
                        'serialnumber' => ['type' => 'string'],
                        'car_id' => ['type' => 'integer'],
                        'car' => [
                            'type' => 'object',
                            'nullable' => true,
                            'properties' => [
                                'id' => ['type' => 'integer'],
                                'name' => ['type' => 'string'],
                                'registration_number' => ['type' => 'string', 'nullable' => true],
                            ],
                        ],
                    ],
                    'required' => ['id', 'name', 'serialnumber', 'car_id'],
                ],
                'PaginationMeta' => [
                    'type' => 'object',
                    'properties' => [
                        'current_page' => ['type' => 'integer'],
                        'last_page' => ['type' => 'integer'],
                        'per_page' => ['type' => 'integer'],
                        'total' => ['type' => 'integer'],
                    ],
                    'required' => ['current_page', 'last_page', 'per_page', 'total'],
                ],
                'PaginatedCars' => [
                    'type' => 'object',
                    'properties' => [
                        'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/Car']],
                        'links' => ['type' => 'object'],
                        'meta' => ['$ref' => '#/components/schemas/PaginationMeta'],
                    ],
                ],
                'PaginatedParts' => [
                    'type' => 'object',
                    'properties' => [
                        'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/Part']],
                        'links' => ['type' => 'object'],
                        'meta' => ['$ref' => '#/components/schemas/PaginationMeta'],
                    ],
                ],
                'Message' => [
                    'type' => 'object',
                    'properties' => ['message' => ['type' => 'string']],
                    'required' => ['message'],
                ],
            ],
        ];
    }

    /**
     * Get OpenAPI paths (endpoints).
     */
    private function getPaths(): array
    {
        return [
            '/login' => [
                'post' => [
                    'summary' => 'Login',
                    'tags' => ['Authentication'],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'username' => ['type' => 'string'],
                                        'password' => ['type' => 'string'],
                                        'remember' => ['type' => 'boolean'],
                                    ],
                                    'required' => ['username', 'password'],
                                ],
                            ],
                        ],
                    ],
                    'responses' => [
                        '200' => [
                            'description' => 'OK',
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'message' => ['type' => 'string'],
                                            'user' => ['$ref' => '#/components/schemas/User'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        '422' => ['description' => 'Validation error'],
                    ],
                ],
            ],
            '/logout' => [
                'post' => [
                    'summary' => 'Logout',
                    'tags' => ['Authentication'],
                    'security' => [['cookieAuth' => [], 'xsrfToken' => []]],
                    'responses' => [
                        '200' => [
                            'description' => 'OK',
                            'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/Message']]],
                        ],
                    ],
                ],
            ],
            '/user' => [
                'get' => [
                    'summary' => 'Current user',
                    'tags' => ['Authentication'],
                    'responses' => [
                        '200' => [
                            'description' => 'OK (null when unauthenticated)',
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'oneOf' => [
                                            ['$ref' => '#/components/schemas/User'],
                                            ['type' => 'null'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            '/cars' => [
                'get' => [
                    'summary' => 'List cars',
                    'tags' => ['Cars'],
                    'parameters' => [
                        ['name' => 'search', 'in' => 'query', 'schema' => ['type' => 'string']],
                        ['name' => 'is_registered', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['', '0', '1']]],
                        ['name' => 'page', 'in' => 'query', 'schema' => ['type' => 'integer']],
                        ['name' => 'per_page', 'in' => 'query', 'schema' => ['type' => 'integer']],
                        ['name' => 'json', 'in' => 'query', 'schema' => ['type' => 'integer', 'enum' => [1]]],
                    ],
                    'responses' => [
                        '200' => ['description' => 'OK', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/PaginatedCars']]]],
                    ],
                ],
                'post' => [
                    'summary' => 'Create car',
                    'tags' => ['Cars'],
                    'security' => [['cookieAuth' => [], 'xsrfToken' => []]],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'name' => ['type' => 'string'],
                                        'is_registered' => ['type' => 'boolean'],
                                        'registration_number' => ['type' => 'string', 'nullable' => true],
                                    ],
                                    'required' => ['name'],
                                ],
                            ],
                        ],
                    ],
                    'responses' => [
                        '201' => ['description' => 'Created'],
                        '422' => ['description' => 'Validation error'],
                    ],
                ],
            ],
            '/cars/{id}' => [
                'get' => [
                    'summary' => 'Show car',
                    'tags' => ['Cars'],
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                    'responses' => [
                        '200' => [
                            'description' => 'OK',
                            // Response may be plain Car or wrapped under { data: Car }
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'oneOf' => [
                                            ['$ref' => '#/components/schemas/Car'],
                                            [
                                                'type' => 'object',
                                                'properties' => [
                                                    'data' => ['$ref' => '#/components/schemas/Car'],
                                                ],
                                                'required' => ['data'],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        '404' => ['description' => 'Not found'],
                    ],
                ],
                'put' => [
                    'summary' => 'Update car',
                    'tags' => ['Cars'],
                    'security' => [['cookieAuth' => [], 'xsrfToken' => []]],
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                    'requestBody' => ['required' => true, 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/Car']]]],
                    'responses' => [
                        '200' => ['description' => 'OK'],
                        '404' => ['description' => 'Not found'],
                        '422' => ['description' => 'Validation error'],
                    ],
                ],
                'delete' => [
                    'summary' => 'Delete car',
                    'tags' => ['Cars'],
                    'security' => [['cookieAuth' => [], 'xsrfToken' => []]],
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                    'responses' => [
                        '200' => ['description' => 'OK'],
                        '404' => ['description' => 'Not found'],
                    ],
                ],
            ],
            '/parts' => [
                'get' => [
                    'summary' => 'List parts',
                    'tags' => ['Parts'],
                    'parameters' => [
                        ['name' => 'search', 'in' => 'query', 'schema' => ['type' => 'string']],
                        ['name' => 'car_id', 'in' => 'query', 'schema' => ['type' => 'integer']],
                        ['name' => 'car_name', 'in' => 'query', 'schema' => ['type' => 'string']],
                        ['name' => 'page', 'in' => 'query', 'schema' => ['type' => 'integer']],
                        ['name' => 'per_page', 'in' => 'query', 'schema' => ['type' => 'integer']],
                        ['name' => 'json', 'in' => 'query', 'schema' => ['type' => 'integer', 'enum' => [1]]],
                    ],
                    'responses' => [
                        '200' => ['description' => 'OK', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/PaginatedParts']]]],
                    ],
                ],
                'post' => [
                    'summary' => 'Create part',
                    'tags' => ['Parts'],
                    'security' => [['cookieAuth' => [], 'xsrfToken' => []]],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'name' => ['type' => 'string'],
                                        'serialnumber' => ['type' => 'string'],
                                        'car_id' => ['type' => 'integer'],
                                    ],
                                    'required' => ['name', 'serialnumber', 'car_id'],
                                ],
                            ],
                        ],
                    ],
                    'responses' => [
                        '201' => ['description' => 'Created'],
                        '422' => ['description' => 'Validation error'],
                    ],
                ],
            ],
            '/parts/{id}' => [
                'get' => [
                    'summary' => 'Show part',
                    'tags' => ['Parts'],
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                    'responses' => [
                        '200' => [
                            'description' => 'OK',
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'oneOf' => [
                                            ['$ref' => '#/components/schemas/Part'],
                                            [
                                                'type' => 'object',
                                                'properties' => [
                                                    'data' => ['$ref' => '#/components/schemas/Part'],
                                                ],
                                                'required' => ['data'],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        '404' => ['description' => 'Not found'],
                    ],
                ],
                'put' => [
                    'summary' => 'Update part',
                    'tags' => ['Parts'],
                    'security' => [['cookieAuth' => [], 'xsrfToken' => []]],
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                    'requestBody' => ['required' => true, 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/Part']]]],
                    'responses' => [
                        '200' => ['description' => 'OK'],
                        '404' => ['description' => 'Not found'],
                        '422' => ['description' => 'Validation error'],
                    ],
                ],
                'delete' => [
                    'summary' => 'Delete part',
                    'tags' => ['Parts'],
                    'security' => [['cookieAuth' => [], 'xsrfToken' => []]],
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]],
                    'responses' => [
                        '200' => ['description' => 'OK'],
                        '404' => ['description' => 'Not found'],
                    ],
                ],
            ],
        ];
    }
}
