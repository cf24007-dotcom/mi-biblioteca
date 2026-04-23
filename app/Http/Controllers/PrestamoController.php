<?php
namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller {

    public function index() {
        return response()->json(Prestamo::all());
    }

    public function show($id) {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['mensaje' => 'No encontrado'], 404);
        return response()->json($prestamo);
    }

    public function store(Request $request) {
        $prestamo = Prestamo::create($request->all());
        return response()->json($prestamo, 201);
    }

    public function update(Request $request, $id) {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['mensaje' => 'No encontrado'], 404);
        $prestamo->update($request->all());
        return response()->json($prestamo);
    }

    public function destroy($id) {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['mensaje' => 'No encontrado'], 404);
        $prestamo->delete();
        return response()->json(['mensaje' => 'Eliminado correctamente']);
    }
}