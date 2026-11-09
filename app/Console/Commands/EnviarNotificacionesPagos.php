<?php

namespace App\Console\Commands;

use App\Mail\PagoPorVencerMail;
use App\Models\PagoRecurrente;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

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

        try {
            $pagosANotificar = PagoRecurrente::where('estado', '!=', 'pagado')
                ->whereRaw('DATE_SUB(fecha_vencimiento, INTERVAL preaviso DAY) <= ?', [now()->toDateString()])
                ->with(['user', 'categoria'])
                ->get();
        } catch (\Throwable $e) {
            // Fallback en caso de que la columna en la base de datos se llame dias_preaviso
            $pagosANotificar = PagoRecurrente::where('estado', '!=', 'pagado')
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
