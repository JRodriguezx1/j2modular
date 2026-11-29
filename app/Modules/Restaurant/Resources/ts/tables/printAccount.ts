import type { DataInvoice } from '../reservations/types';

// Envía una sola solicitud de impresión.
// Esta función no cobra ni modifica la cuenta.
export async function printAccount(
    dataInvoice: DataInvoice
): Promise<void> {
    const controller = new AbortController();

    // Evitar que la solicitud quede esperando indefinidamente.
    const timeout = window.setTimeout(() => controller.abort(), 15000);

    try {
        const response = await fetch(
            'https://servidorimpresionposws-production.up.railway.app/api/print/printJob',
            {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                signal: controller.signal,
                body: JSON.stringify({
                    businessId: dataInvoice.host,
                    sucursal: dataInvoice.sucursal,
                    printerName: 'CAJA',
                    tipoTicket: 'ticket',
                    content: dataInvoice,
                }),
            }
        );

        if (!response.ok) {
            throw new Error(
                `El servidor de impresión respondió con HTTP ${response.status}.`
            );
        }

        // Una respuesta HTTP correcta confirma la recepción de la solicitud.
        // No garantiza que la impresora haya terminado de imprimir.
    } finally {
        window.clearTimeout(timeout);
    }
}