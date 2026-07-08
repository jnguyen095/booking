<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    protected $helpers = ['form', 'url', 'text', 'number', 'app'];

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);
    }

    /**
     * Returns a standardized JSON response for AJAX/API endpoints.
     */
    protected function jsonResponse(bool $success, string $message = '', array $data = [], int $statusCode = 200)
    {
        return $this->response->setStatusCode($statusCode)->setJSON(array_merge([
            'success' => $success,
            'message' => $message,
        ], $data));
    }

    protected function jsonError(string $message, int $statusCode = 400, array $data = [])
    {
        return $this->jsonResponse(false, $message, $data, $statusCode);
    }

    protected function jsonSuccess(string $message = '', array $data = [])
    {
        return $this->jsonResponse(true, $message, $data, 200);
    }

    /**
     * Returns request input regardless of whether the client sent a JSON
     * body (typical for REST API clients) or standard form-encoded fields.
     */
    protected function input(): array
    {
        $json = $this->request->getJSON(true);

        if (is_array($json) && $json !== []) {
            return $json;
        }

        return $this->request->getMethod() === 'get' ? $this->request->getGet() : $this->request->getPost();
    }
}
