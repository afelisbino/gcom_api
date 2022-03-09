<?php

namespace App\Filters;

use App\Models\SistemaModel;
use CodeIgniter\Config\Services;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthAccessSysFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $response = service('response');
        $requestService = service('request');

        if (!$requestService->hasHeader("Access-Token")) {

            $response->setStatusCode(401);
            $response->setJson(['status' => false, 'msg' => 'Token de acesso não informado!']);

            return $response;
        }
        else{
            if(!Services::session()->has('sistena')){
                $sistema = new SistemaModel();

                if(!$sistema->validarTokenAcesso($requestService->getHeaderLine('Access-Token'))){
                
                    $response->setStatusCode(401);
                    $response->setJson(['status' => false, 'msg' => 'Token de acesso invalido!']);
        
                    return $response;
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}