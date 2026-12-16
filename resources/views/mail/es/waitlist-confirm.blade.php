<!DOCTYPE html>
<html lang="es">
<body style="margin:0;padding:0;background:#061121;font-family:Figtree,Segoe UI,Arial,sans-serif;color:#F4F5E8;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#061121;">
        <tr>
            <td align="center" style="padding:48px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#142644;border-radius:20px;">
                    <tr>
                        <td style="padding:40px 36px 12px;text-align:center;">
                            <p style="margin:0;font-family:Caveat,'Segoe Print',cursive;font-size:26px;color:#ADDBA1;">La torre de control avisa</p>
                            <h1 style="margin:8px 0 0;font-family:Unbounded,'Arial Black',sans-serif;font-size:24px;letter-spacing:.04em;text-transform:uppercase;color:#F4F5E8;">Confirma tu correo</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 36px 8px;font-size:16px;line-height:1.6;color:#F4F5E8;">
                            Pediste que te avisáramos cuando abra la campaña de la pista del OVNIPORTO.
                            Toca el botón para confirmar. Si no fuiste tú, ignora este correo: no pasa nada.
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:24px 36px 36px;">
                            <a href="{{ $confirmUrl }}" style="display:inline-block;background:#54C933;color:#061121;font-weight:600;text-decoration:none;padding:14px 28px;border-radius:999px;">Confirmar correo</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 36px 36px;text-align:center;font-family:Caveat,'Segoe Print',cursive;font-size:22px;color:#ADDBA1;">Te guardé un lugar.</td>
                    </tr>
                </table>
                <p style="margin:20px 0 0;font-size:12px;color:#ADDBA1;opacity:.7;">OVNIPORTO · Lages, SC</p>
                <p style="margin:12px 0 0;font-size:12px;color:#ADDBA1;opacity:.7;">¿Ya no quieres recibir estos correos? <a href="{{ $unsubscribeUrl }}" style="color:#ADDBA1;">Sal de la lista</a>.</p>
            </td>
        </tr>
    </table>
</body>
</html>
