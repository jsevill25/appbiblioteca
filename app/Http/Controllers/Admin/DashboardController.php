<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        // Asegura que sólo usuarios autenticados lleguen aquí;
        // las rutas ya aplican el middleware 'admin' en routes/web.php
        $this->middleware('auth');
    }

    /**
     * Mostrar dashboard admin.
     */
    public function index(Request $request)
    {
        // puedes pasar datos estadísticos si los necesitas
        return view('admin.dashboard');
    }
}
