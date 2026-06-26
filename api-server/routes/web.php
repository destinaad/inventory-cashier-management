<?php

use Illuminate\Support\Facades\DB;

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

//route buat test connection db udah nyambung apa belum
$router->get('/db-test', function () {
    try {
        $results = DB::select('SELECT DATABASE() as db');
        return response()->json(['database' => $results[0]->db]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
});

//route buat authentication
$router->group(['middleware' => 'auth'], function () use ($router) {
    $router->get('/transaksi', 'TransaksiController@index');
    // route lain yang butuh token, aka ni route gak bisa ngapa ngapain kalo gak login. di postman harus pake authorized dlu. ^^
    $router->get('/transaksi', 'TransaksiController@index'); // mendapatkan transaksi dari database
    $router->post('/transaksi', 'TransaksiController@store'); //Membuat transaksi
    $router->get('/transaksi/{id}', 'TransaksiController@show'); //mendapatkan transaksi berdasarkan id
    $router->post('/detail_transaksi', 'DetailTransaksiController@store'); //membuat detail transaksi setelah user membuat transaksi (otomatis)
    $router->put('/detail_transaksi/{id}', 'DetailTransaksiController@update'); //mengedit detail transaksi berdasarkan id
    $router->get('/detail_transaksi', 'DetailTransaksiController@index'); //mendapatkan detail transaksi dari tabel detail_transaksi
    $router->post('/kasir/checkout', 'KasirController@checkout'); //membuat transaksi (check out kasir)
    $router->get('/kasir/cek_stok', 'KasirController@cekStok'); //mendapatkan info stok saat kasir ingin menambahkan barang
    $router->get('/barang', 'BarangController@search'); //mendapatkan barang dari database
    $router->get('/api/transaksi', 'TransaksiController@index');
    $router->post('/api/transaksi', 'TransaksiController@store');
    $router->get('/api/transaksi/{id}', 'TransaksiController@show');
    $router->delete('/transaksi/{id}', 'TransaksiController@delete'); //menghapus transaksi berdasarkan id
    // $router->get('/laporan/harian', 'LaporanController@harian');
    // $router->get('/laporan/harian/pdf', 'LaporanController@harianPdf');

});

//route login sma logout
$router->post('/login', 'AuthController@login');
$router->post('/logout', ['middleware' => 'auth', 'uses' => 'AuthController@logout']); //ini logoutnya pake token, user login pake token buat divalidasi baru bisa logout.

// $router->post('/login', function (Illuminate\Http\Request $request) {
//     $data = $request->json()->all();
//     $username = $data['username'];
//     $password = $data['password'];

//     if ($username === 'CASHIER' && $password === 'rahasia2') {
//         return response()->json([
//             'token' => base64_encode('admin-token'),
//             'role' => 'admin'
//         ]);
//     }

//     return response()->json(['message' => 'Unauthorized'], 401);
// });

// Autentikasi
$router->post('logout', 'AuthController@logout');

// Manajemen Barang
$router->get('barangall', 'BarangController@index');
$router->post('barang', 'BarangController@store');
$router->get('barang/{id}', 'BarangController@show');
$router->put('barang/{id}', 'BarangController@update');
$router->delete('barang/{id}', 'BarangController@destroy');

// Manajemen Kategori
$router->get('kategori', 'KategoriController@index');
$router->post('kategori', 'KategoriController@store');
$router->put('kategori/{id}', 'KategoriController@update');
$router->delete('kategori/{id}', 'KategoriController@destroy');