<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthUserFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $auth = service('session');
        $response = service('response');

        if (!$auth->has('token_user')){

            $response->setStatusCode(401);
            $response->setBody(json_encode(['status' => false, 'msg' => 'Autenticação invalida, necessario logar no sistema!']));

            return $response;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}