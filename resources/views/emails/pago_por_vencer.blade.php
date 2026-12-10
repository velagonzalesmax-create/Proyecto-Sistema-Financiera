<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviso de Pago por Vencer</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F8FAFC; font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0F172A;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F8FAFC; padding: 40px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 580px; background-color: #ffffff; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0F172A 0%, #1D4ED8 100%); padding: 32px 24px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 22px; font-weight: 700; letter-spacing: -0.02em;">
                                FinanControl · Gestión Financiera
                            </h1>
                            <p style="margin: 8px 0 0 0; color: #BFDBFE; font-size: 13px; font-weight: 500;">
                                Recordatorio Automático de Pago Recurrente
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 32px 28px;">
                            <p style="margin: 0 0 14px 0; font-size: 16px; line-height: 1.5; color: #0F172A;">
                                Hola, <strong>{{ $pago->user->name ?? 'Usuario' }}</strong>
                            </p>
                            <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Te informamos que tienes un compromiso recurrente próximo a vencer. Verifica tu saldo disponible y registra el pago a tiempo para mantener tu control financiero al día.
                            </p>

                            <!-- Detalle del Pago Card -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 28px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td style="padding: 8px 0; font-size: 12px; color: #475569; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em;">
                                                    Servicio
                                                </td>
                                                <td style="padding: 8px 0; font-size: 15px; color: #0F172A; font-weight: 700; text-align: right;">
                                                    {{ $pago->nombre }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; font-size: 12px; color: #475569; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; border-top: 1px dashed #E2E8F0;">
                                                    Categoría
                                                </td>
                                                <td style="padding: 8px 0; font-size: 14px; color: #0F172A; font-weight: 500; text-align: right; border-top: 1px dashed #E2E8F0;">
                                                    {{ $pago->categoria->nombre ?? 'General' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; font-size: 12px; color: #475569; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; border-top: 1px dashed #E2E8F0;">
                                                    Monto a Pagar
                                                </td>
                                                <td style="padding: 8px 0; font-size: 18px; color: #E11D48; font-weight: 800; text-align: right; font-variant-numeric: tabular-nums; border-top: 1px dashed #E2E8F0;">
                                                    S/ {{ number_format($pago->monto, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; font-size: 12px; color: #475569; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; border-top: 1px dashed #E2E8F0;">
                                                    Fecha de Vencimiento
                                                </td>
                                                <td style="padding: 8px 0; font-size: 15px; color: #D97706; font-weight: 700; text-align: right; font-variant-numeric: tabular-nums; border-top: 1px dashed #E2E8F0;">
                                                    {{ \Carbon\Carbon::parse($pago->fecha_vencimiento)->format('d/m/Y') }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Botón CTA -->
                            <div style="text-align: center; margin: 28px 0 12px 0;">
                                <a href="{{ route('pagos-recurrentes.index') }}"
                                   style="display: inline-block; background-color: #0F172A; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; padding: 13px 28px; border-radius: 12px;">
                                    Ir al Sistema y Gestionar Pago &rarr;
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F8FAFC; padding: 20px 24px; text-align: center; border-top: 1px solid #E2E8F0; font-size: 12px; color: #64748B;">
                            <p style="margin: 0 0 4px 0;">
                                Este es un correo automático generado por tu Sistema de Gestión Financiera.
                            </p>
                            <p style="margin: 0;">
                                &copy; {{ date('Y') }} FinanControl. Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
