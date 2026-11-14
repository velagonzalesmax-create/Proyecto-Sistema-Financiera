<?php

namespace App\Http\Controllers;

use App\Models\PagoRecurrente;
use App\Models\Categoria;
use App\Models\Movimiento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class PagoRecurrenteController extends Controller
{
    /**
     * Muestra la lista de pagos recurrentes del usuario y las categorías para el formulario.
     */
    public function index()
    {
        // Ejecución silenciosa de notificaciones automáticas para web hosting sin Cron Job
        try {
            Artisan::call('pagos:notificar');
        } catch (\Throwable $e) {
            // Silencioso para no interrumpir la experiencia de usuario
        }

        $userId = Auth::id();

        $pagos = PagoRecurrente::where('user_id', $userId)
            ->with('categoria')
            ->orderBy('fecha_vencimiento', 'asc')
            ->get();

        $categorias = Categoria::where('user_id', $userId)->get();

        return view('pagos_recurrentes.index', compact('pagos', 'categorias'));
    }

    /**
     * Guarda un nuevo pago recurrente.
     */
    public function store(Request $request)
    {
        $userId = Auth::id();

        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'monto' => 'required|numeric|min:0.01',
            'frecuencia' => 'required|in:unico,semanal,mensual,anual',
            'fecha_vencimiento' => 'required|date',
            'dias_preaviso' => 'required|integer|min:1|max:30',
        ]);

        PagoRecurrente::create([
            'user_id' => $userId,
            'categoria_id' => $request->categoria_id,
            'nombre' => $request->nombre,
            'monto' => $request->monto,
            'frecuencia' => $request->frecuencia,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'dias_preaviso' => $request->dias_preaviso,
            'estado' => 'pendiente',
            'notificado' => false,
        ]);

        return redirect()->back()->with('success', 'Pago recurrente programado con éxito.');
    }

    /**
     * Actualiza un pago recurrente existente.
     *
     * @param Request $request
     * @param int|string $id
     */
    public function update(Request $request, $id)
    {
        $userId = Auth::id();

        $pago = PagoRecurrente::where('user_id', $userId)->findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'monto' => 'required|numeric|min:0.01',
            'frecuencia' => 'required|in:unico,semanal,mensual,anual',
            'fecha_vencimiento' => 'required|date',
            'dias_preaviso' => 'required|integer|min:1|max:30',
        ]);

        $pago->update([
            'categoria_id' => $request->categoria_id,
            'nombre' => $request->nombre,
            'monto' => $request->monto,
            'frecuencia' => $request->frecuencia,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'dias_preaviso' => $request->dias_preaviso,
        ]);

        return redirect()->back()->with('success', 'Pago recurrente actualizado con éxito.');
    }

    /**
     * Marca un pago recurrente como pagado, registra el gasto y actualiza su fecha de vencimiento según la frecuencia.
     *
     * @param int|string $id
     */
    public function marcarComoPagado($id)
    {
        $userId = Auth::id();

        $pago = PagoRecurrente::where('user_id', $userId)->findOrFail($id);

        // Registrar un nuevo movimiento/transacción como gasto
        Movimiento::create([
            'user_id' => $userId,
            'categoria_id' => $pago->categoria_id,
            'monto' => $pago->monto,
            'tipo' => 'gasto',
            'descripcion' => 'Pago de: ' . $pago->nombre,
            'fecha' => Carbon::now()->toDateString(),
        ]);

        if ($pago->frecuencia === 'unico') {
            $pago->estado = 'pagado';
            $pago->notificado = true;
            $pago->save();

            session()->flash('success', 'Pago único registrado como gasto y marcado como pagado.');
        } else {
            $fecha = Carbon::parse($pago->fecha_vencimiento);

            if ($pago->frecuencia === 'semanal') {
                $pago->fecha_vencimiento = $fecha->addWeek()->toDateString();
            } elseif ($pago->frecuencia === 'anual') {
                $pago->fecha_vencimiento = $fecha->addYear()->toDateString();
            } else {
                // mensual por defecto
                $pago->fecha_vencimiento = $fecha->addMonth()->toDateString();
            }

            $pago->estado = 'pendiente';
            $pago->notificado = false;
            $pago->save();

            session()->flash('success', 'Pago registrado como egreso y reprogramado automáticamente (' . ucfirst($pago->frecuencia) . ').');
        }

        return redirect()->back();
    }

    /**
     * Elimina un pago recurrente del usuario.
     *
     * @param int|string $id
     */
    public function destroy($id)
    {
        $userId = Auth::id();

        $pago = PagoRecurrente::where('user_id', $userId)->findOrFail($id);
        $pago->delete();

        return redirect()->back()->with('success', 'Pago recurrente eliminado.');
    }
}