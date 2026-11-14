<?php

namespace App\Console\Commands;

use App\Mail\PagoPorVencerMail;
use App\Models\PagoRecurrente;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class EnviarNotificacionesPagos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pagos:notificar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envía alertas por correo de pagos recurrentes próximos a vencer según el preaviso';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Consultando pagos recurrentes para enviar notificaciones...');

        // Asegurar que la columna notificado exista en caso de hosting sin migraciones manuales
        try {
            if (!Schema::hasColumn('pagos_recurrentes', 'notificado')) {
                Schema::table('pagos_recurrentes', function ($table) {
                    $table->boolean('notificado')->default(false);
                });
            }
        } catch (\Throwable $e) {
            // Silencioso si no hay permisos de alter
        }

        try {
            $pagosANotificar = PagoRecurrente::where('estado', '!=', 'pagado')
                ->where('notificado', false)
                ->whereRaw('DATE_SUB(fecha_vencimiento, INTERVAL preaviso DAY) <= ?', [now()->toDateString()])
                ->with(['user', 'categoria'])
                ->get();
        } catch (\Throwable $e) {
            // Fallback en caso de que la columna en la base de datos se llame dias_preaviso
            $query = PagoRecurrente::where('estado', '!=', 'pagado');

            try {
                if (Schema::hasColumn('pagos_recurrentes', 'notificado')) {
                    $query->where('notificado', false);
                }
            } catch (\Throwable $ex) {
                // Silencioso
            }

            $pagosANotificar = $query
                ->whereRaw('DATE_SUB(fecha_vencimiento, INTERVAL dias_preaviso DAY) <= ?', [now()->toDateString()])
                ->with(['user', 'categoria'])
                ->get();
        }

        $this->info("Pagos encontrados: {$pagosANotificar->count()}");

        $enviados = 0;

        foreach ($pagosANotificar as $pago) {
            if ($pago->user && !empty($pago->user->email)) {
                try {
                    Mail::to($pago->user->email)->send(new PagoPorVencerMail($pago));

                    try {
                        $pago->notificado = true;
                        $pago->save();
                    } catch (\Throwable $te) {
                        Log::warning("No se pudo marcar notificado en pago ID {$pago->id}: " . $te->getMessage());
                    }

                    $this->info("Correo enviado a {$pago->user->email} para el pago: {$pago->nombre}");
                    $enviados++;
                } catch (\Exception $e) {
                    $this->error("Error enviando correo a {$pago->user->email}: " . $e->getMessage());
                    Log::error("Error enviando notificación de pago recurrente ID {$pago->id}: " . $e->getMessage());
                }
            }
        }

        $this->info("Proceso completado. Total de correos enviados: {$enviados}");

        return Command::SUCCESS;
    }
}
