import { msjalertToast } from '../appFunction';
import type { payData } from './orderApi';

// Envía una sola solicitud de impresión. Esta función no cobra ni modifica la cuenta.
export async function printAccount(paidResult:payData, pdfWindow:Window|null = null): Promise<void> {
    const controller = new AbortController();
    // Evitar que la solicitud quede esperando indefinidamente.
    const timeout = window.setTimeout(() => controller.abort(), 15000);

    // Mostrar el PDF independientemente del envío a la impresora.
    try{
        if(!pdfWindow || pdfWindow.closed)throw new Error('La pestaña del comprobante no está disponible.');
        pdfWindow.location.replace(`/admin/printPDFPOS?id=${encodeURIComponent(String(paidResult.idfactura))}`);
    }catch(error){
        console.error('No se pudo abrir el PDF:', error);
        msjalertToast('warning', 'Cobro realizado',`No se pudo abrir el PDF de la factura ${paidResult.idfactura}. Puedes consultarla desde Caja.`);
    }

    try{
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
                    businessId: paidResult.dataInvoice.host,
                    sucursal: paidResult.dataInvoice.sucursal,
                    printerName: 'CAJA',
                    tipoTicket: 'ticket',
                    content: paidResult.dataInvoice,
                }),
            }
        );

        if(!response.ok)
            throw new Error(`El servidor de impresión respondió con HTTP ${response.status}.`);
        // Una respuesta HTTP correcta confirma la recepción de la solicitud. No garantiza que la impresora haya terminado de imprimir.
    }finally{
        window.clearTimeout(timeout);
    }
}