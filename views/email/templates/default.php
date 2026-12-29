<?php
/** @var string $title */
/** @var string $body */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Notificación') ?></title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif; color:#111111;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:40px 16px;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background-color:#ffffff; border-radius:8px; padding:32px 28px; box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                    <tr>
                        <td align="center" style="font-size:15px; line-height:1.6; color:#111111;">
                            <?= nl2br(htmlspecialchars($body ?? '')) ?>
                        </td>
                    </tr>
                </table>

                <p style="margin:24px 0 0; font-size:12px; color:#888888;">
                    Este correo fue enviado automáticamente.
                </p>

            </td>
        </tr>
    </table>

</body>
</html>
