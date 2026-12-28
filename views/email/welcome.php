<!DOCTYPE html>
<html lang="es-AR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Bienvenido/a!</title>
    <style>
        :root {
            --color-primary: #2a9d8f;
            --color-primary-hover: #21867a;
            --color-primary-light: #e6f4f1;
            --color-text: #264653;
            --color-text-muted: #6b7f8a;
            --color-background: #f4f7f6;
            --color-surface: #ffffff;
            --color-border: #d9e2e0;
            --radius: 10px;
        }

        body {
            margin: 0;
            padding: 0;
            background: var(--color-background);
            font-family: -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: var(--color-text);
            -webkit-font-smoothing: antialiased;
        }

        .email-wrapper {
            background: var(--color-background);
            padding: 32px 16px;
        }

        .email-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius);
            max-width: 560px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(38, 70, 83, 0.06);
        }

        .email-header {
            background: var(--color-primary);
            padding: 24px;
            text-align: center;
        }

        .email-logo {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .email-body {
            padding: 32px 32px 24px;
            text-align: left;
        }

        .email-check {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--color-primary-light);
            color: var(--color-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            margin: 0 auto 16px;
            line-height: 1;
        }

        .email-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--color-text);
            margin: 0 0 16px;
            line-height: 1.3;
            text-align: center;
        }

        .email-text {
            font-size: 15px;
            line-height: 1.6;
            color: var(--color-text);
            margin: 0 0 16px;
        }

        .email-text--muted {
            color: var(--color-text-muted);
            font-size: 13px;
            text-align: center;
        }

        .email-button-wrapper {
            margin: 24px 0;
            width: 100%;
        }

        .email-button {
            display: inline-block;
            background: var(--color-primary);
            color: #ffffff !important;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: var(--radius);
        }

        .email-button:hover {
            background: var(--color-primary-hover);
        }

        .email-footer {
            background: var(--color-background);
            padding: 16px 24px;
            text-align: center;
            border-top: 1px solid var(--color-border);
        }

        .email-footer p {
            margin: 0;
            font-size: 12px;
            color: var(--color-text-muted);
        }
    </style>
</head>

<body>
    <table role="presentation" class="email-wrapper" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center">
                <table role="presentation" class="email-card" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td class="email-header">
                            <div class="email-logo"><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></div>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-body">
                            <div class="email-check" aria-hidden="true">✓</div>

                            <h1 class="email-title">¡Bienvenido/a,
                                <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>!
                            </h1>

                            <p class="email-text">
                                Tu correo <strong><?= htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8') ?></strong>
                                fue validado correctamente. Ya podés empezar a usar
                                <strong><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></strong>.
                            </p>

                            <p class="email-text">
                                Gracias por sumarte. Estamos muy contentos de tenerte con nosotros.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0"
                                class="email-button-wrapper">
                                <tr>
                                    <td align="center">
                                        <a href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>" class="email-button" target="_blank" rel="noopener">
                                            Iniciar sesión
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p class="email-text email-text--muted">
                                Si tenés alguna duda, respondé este correo y te ayudamos.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-footer">
                            <p>© <?= date('Y') ?> <?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?>. Todos los
                                derechos reservados.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>

</html>