<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
/*
*TRUE para funcionar sem configurar a rota e FALSE para obrigar a configuração da rota
*/
$routes->setAutoRoute(false);


/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

$routes->group('api', function ($routes) {
	$routes->group('v1', ['namespace' => 'App\Api\v1'], function ($routes) {
		$routes->group('category', function ($routes) {
			$routes->post('new', 'Categoria::newCategory', ['filter' => 'auth_user']);
			$routes->get('list', 'Categoria::index', ['filter' => 'auth_user']);
			$routes->delete('delete', 'Categoria::deleteCategory', ['filter' => 'auth_user']);
			$routes->patch('update', 'Categoria::updateCategory', ['filter' => 'auth_user']);
			$routes->get('find', 'Categoria::searchCategory', ['filter' => 'auth_user']);
			$routes->get('list_all', 'Categoria::listCategory', ['filter' => 'auth_user']);
		});

		$routes->group('provider', function ($routes) {
			$routes->post('new', 'Fornecedor::newProvider', ['filter' => 'auth_user']);
			$routes->get('list', 'Fornecedor::index', ['filter' => 'auth_user']);
			$routes->delete('delete', 'Fornecedor::deleteProvider', ['filter' => 'auth_user']);
			$routes->put('update', 'Fornecedor::updateProvider', ['filter' => 'auth_user']);
			$routes->get('find', 'Fornecedor::searchProvider', ['filter' => 'auth_user']);
			$routes->get('list_all', 'Fornecedor::listProvider', ['filter' => 'auth_user']);
		});

		$routes->group('product', function ($routes) {
			$routes->post('new', 'Produto::newProduct', ['filter' => 'auth_user']);
			$routes->get('list', 'Produto::index', ['filter' => 'auth_user']);
			$routes->get('list_disabled', 'Produto::listDisabledProduct', ['filter' => 'auth_user']);
			$routes->get('all', 'Produto::listAllProduct', ['filter' => 'auth_user']);
			$routes->post('update', 'Produto::updateProduct', ['filter' => 'auth_user']);
			$routes->delete('delete', 'Produto::deleteProduct', ['filter' => 'auth_user']);
			$routes->put('pause', 'Produto::pauseProduct', ['filter' => 'auth_user']);
			$routes->put('avaliable', 'Produto::avaliableProduct', ['filter' => 'auth_user']);
			$routes->group('search', function ($routes) {
				$routes->get('id', 'Produto::searchProductId', ['filter' => 'auth_user']);
				$routes->get('barcode', 'Produto::searchProductCodBarra', ['filter' => 'auth_user']);
			});
		});

		$routes->group('store', function ($routes) {
			$routes->get('list', 'Estoque::index', ['filter' => 'auth_user']);
			$routes->get('find', 'Estoque::searchStore', ['filter' => 'auth_user']);
			$routes->post('new', 'Estoque::newStore', ['filter' => 'auth_user']);
			$routes->group('history', function ($routes) {
				$routes->get('list', 'Estoque::listStoreHistory', ['filter' => 'auth_user']);
			});
			$routes->put('output', 'Estoque::outputProduct', ['filter' => 'auth_user']);
			$routes->put('input', 'Estoque::inputProduct', ['filter' => 'auth_user']);
			$routes->get('minimum', 'Estoque::listMinimumStock', ['filter' => 'auth_user']);
		});

		$routes->group('sale', function ($routes) {
			$routes->get('list', 'Venda::index', ['filter' => 'auth_user']);
			$routes->get('find', 'Venda::findDetailSale', ['filter' => 'auth_user']);
			$routes->delete('delete', 'Venda::deleteSale', ['filter' => 'auth_user']);
			$routes->group('view', function ($routes) {
				$routes->get('today', 'Venda::totalSaleToday', ['filter' => 'auth_user']);
			});
		});

		$routes->group('cash', function ($routes) {
			$routes->get('list', 'Financeiro::index', ['filter' => 'auth_user']);
			$routes->post('open', 'Financeiro::open', ['filter' => 'auth_user']);
			$routes->put('resume', 'Financeiro::resume', ['filter' => 'auth_user']);
			$routes->put('suspend', 'Financeiro::suspend', ['filter' => 'auth_user']);
			$routes->get('detail', 'Financeiro::detailCash', ['filter' => 'auth_user']);
			$routes->group('view', function ($routes) {
				$routes->get('status', 'Financeiro::statusCaixa', ['filter' => 'auth_user']);
			});
			$routes->group('history', function ($routes) {
				$routes->post('input', 'Financeiro::inputCash', ['filter' => 'auth_user']);
				$routes->post('output', 'Financeiro::outputCash', ['filter' => 'auth_user']);
				$routes->get('view', 'Financeiro::historicCashHandling', ['filter' => 'auth_user']);
			});
		});

		$routes->group('client', function ($routes) {
			$routes->get('list', 'Cliente::listClient');
			$routes->post('new', 'Cliente::newClient');
		});

		$routes->group('company', function ($routes) {
			$routes->post('new', 'Empresa::newCompany');
		});

		$routes->group('users', function ($routes) {
			$routes->group('employee', function ($routes) {
				$routes->get('list', 'Funcionario::listEmployee', ['filter' => 'auth_user']);
				$routes->get('get', 'Funcionario::getEmployee', ['filter' => 'auth_user']);
				$routes->post('new', 'Funcionario::newEmployee', ['filter' => 'auth_user']);
				$routes->put('edit', 'Funcionario::editEmployee', ['filter' => 'auth_user']);
				$routes->patch('edit_pass', 'Funcionario::editPasswordEmployee', ['filter' => 'auth_user']);
				$routes->patch('enable', 'Funcionario::enableEmployee', ['filter' => 'auth_user']);
				$routes->patch('disable', 'Funcionario::disableEmployee', ['filter' => 'auth_user']);
			});

			$routes->group('clients', function ($routes) {
				$routes->get('list', 'Usuario::listClients');
				$routes->post('new', 'Usuario::newClient');
				$routes->get('user_email', 'Usuario::getUserEmail');
				$routes->patch('edit_pass', 'Usuario::editPasswordClient');
				$routes->patch('edit_person', 'Usuario::editPersonalData');
			});
		});

		$routes->group('auth', function ($routes) {
			$routes->group('employee', function ($routes) {
				$routes->get('login', "Autenticacao::loginEmployee");
				$routes->post('logout', "Autenticacao::logoutEmployee", ['filter' => 'auth_user']);
				$routes->get('authorization', "Autenticacao::validConnectionToken", ['filter' => 'auth_user']);
			});

			$routes->group('client', function ($routes) {
				$routes->get('login', "Autenticacao::loginClient");
				$routes->post('logout', "Autenticacao::logoutClient");
			});
		});

		$routes->group('system', function ($routes) {
			$routes->cli('add/(:segment)/(:segment)', "Sistema::addSystem/$1/$2");
		});
	});

	$routes->group('v2', ['namespace' => 'App\Api\v2'], function ($routes) {
		$routes->group('sale', function ($routes) {
			$routes->group('bag', function ($routes) {
				$routes->get('list', "Sacola::index", ['filter' => 'auth_system']);
				$routes->post('add', "Sacola::addItem", ['filter' => 'auth_system']);
				$routes->delete('remove', "Sacola::removeItem", ['filter' => 'auth_system']);
				$routes->put('alter', "Sacola::changeQuantity", ['filter' => 'auth_system']);
				$routes->get('total', "Sacola::getTotalVenda", ['filter' => 'auth_system']);
			});

			$routes->post('init', "Venda::startSale", ['filter' => 'auth_system']);
			$routes->put('finish', "Venda::finishSale", ['filter' => 'auth_system']);
			$routes->get('find', "Venda::findDetailSale", ['filter' => 'auth_system']);

			$routes->group('spun', function ($routes) {
				$routes->put('pay', 'Venda::payPayments', ['filter' => 'auth_system']);
				$routes->get('list', 'Venda::listSaleSpun', ['filter' => 'auth_system']);
			});
		});

		$routes->group('cash', function ($routes) {
			$routes->get('list', 'Financeiro::index', ['filter' => 'auth_system']);
			$routes->post('open', 'Financeiro::open', ['filter' => 'auth_system']);
			$routes->put('resume', 'Financeiro::resume', ['filter' => 'auth_system']);
			$routes->put('suspend', 'Financeiro::suspend', ['filter' => 'auth_system']);
			$routes->put('close', 'Financeiro::close', ['filter' => 'auth_system']);
			$routes->group('view', function ($routes) {
				$routes->get('status', 'Financeiro::statusCaixa', ['filter' => 'auth_system']);
			});
			$routes->group('history', function ($routes) {
				$routes->get('view', 'Financeiro::historicCashHandling', ['filter' => 'auth_system']);
			});
		});

		$routes->group('store', function ($routes) {
			$routes->get('minimum', 'Estoque::listMinimumStock', ['filter' => 'auth_system']);
			$routes->get('all', 'Estoque::listAllProduct', ['filter' => 'auth_system']);

			$routes->group('search', function ($routes) {
				$routes->get('barcode', 'Estoque::searchProductCodBarra', ['filter' => 'auth_system']);
			});
		});
	});

	$routes->group('v3', ['namespace' => 'App\Api\v3'], function ($routes) {
		$routes->group('client', function ($routes) {
			$routes->post('new', 'ClienteService::newClient', ['filter' => 'auth_system']);
			$routes->get('get', 'ClienteService::getClient', ['filter' => 'auth_system']);
			$routes->get('list', 'ClienteService::getAllClient', ['filter' => 'auth_system']);

			$routes->group('email', function($routes){
				$routes->post('new', 'EmailService::newEmail', ['filter' => 'auth_client']);
				$routes->get('list', 'EmailService::listEmail', ['filter' => 'auth_client']);
				$routes->get('get', 'EmailService::getEmail', ['filter' => 'auth_client']);
				$routes->put('update', 'EmailService::updateEmail', ['filter' => 'auth_client']);
				$routes->delete('delete', 'EmailService::deleteEmail', ['filter' => 'auth_client']);
			});

			$routes->group('address', function($routes){
				$routes->post('new', 'EnderecoService::newAddress', ['filter' => 'auth_client']);
				$routes->get('list', 'EnderecoService::listAddress', ['filter' => 'auth_client']);
				$routes->get('get', 'EnderecoService::getAddress', ['filter' => 'auth_client']);
				$routes->put('update', 'EnderecoService::updateAddress', ['filter' => 'auth_client']);
				$routes->delete('delete', 'EnderecoService::deleteAddress', ['filter' => 'auth_client']);
			});

			$routes->group('phone', function($routes){
				$routes->post('new', 'TelefoneService::newPhone', ['filter' => 'auth_client']);
				$routes->put('update', 'TelefoneService::updatePhone', ['filter' => 'auth_client']);
				$routes->delete('delete', 'TelefoneService::deletePhone', ['filter' => 'auth_client']);
				$routes->get('get', 'TelefoneService::getPhone', ['filter' => 'auth_client']);
				$routes->get('list', 'TelefoneService::listPhone', ['filter' => 'auth_client']);
			});

			$routes->group('card', function($routes){
				$routes->post('new', 'CartaoService::newCard', ['filter' => 'auth_client']);
				$routes->delete('delete', 'CartaoService::deleteCard', ['filter' => 'auth_client']);
				$routes->get('list', 'CartaoService::listCards', ['filter' => 'auth_client']);
			});
		});

		$routes->group('users', function($routes){
			$routes->get('authentication', 'UsuarioService::getAuth', ['filter' => 'auth_system']);
			$routes->get('logout', 'UsuarioService::logoutClient', ['filter' => 'auth_client']);
			$routes->put('new_password', 'UsuarioService::setNewPassword', ['filter' => 'auth_system']);
		});
		
	});

	$routes->group('config', ['namespace' => 'App\Controllers'], function ($routes) {
		$routes->group('user', function ($routes) {
			$routes->post('first', 'UsersController::newEmployee');
		});

		$routes->cli('migration', 'MigrationDataController::importCaixa');
		$routes->cli('correction/(:any)/(:num)', 'CorrectionSaleTotalController::index/$1/$2');
	});
});

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
