<?php

namespace App\Filters;

use App\Libraries\Uuid;
use App\Models\SistemaModel;
use CodeIgniter\Config\Services;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthClientFilter implements FilterInterface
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
            if(!Services::session()->has('usuarioCliente')){
                $response->setStatusCode(401);
                $response->setJson(['status' => false, 'msg' => 'Acesso negado, realizar login no sistema']);
           
                return $response;
            }
            else if(empty($requestService->getHeaderLine('Access-User-Token'))){
                $response->setStatusCode(401);
                $response->setJson(['status' => false, 'msg' => 'Token de acesso não informado, realizar login no sistema']);

                return $response;
            }
            else if(!Uuid::is_valid($requestService->getHeaderLine('Access-User-Token')) || (Services::session()->get('Token-User') !=  $requestService->getHeaderLine('Access-User-Token'))){
                $response->setStatusCode(401);
                $response->setJson(['status' => false, 'msg' => 'Token de acesso invalido, realizar login no sistema']);

                return $response;
            }
            else if(!Services::session()->has('sistema')){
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