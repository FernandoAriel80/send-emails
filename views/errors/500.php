<?php
/**
 * Vista genérica de error 500.
 * No muestra detalles de la excepción al usuario (solo al log).
 *
 * Variables opcionales que puede pasar el handler:
 *   $errorId (string)  — ID corto para que el usuario lo mencione a soporte.
 *   $supportEmail      — email/URL de soporte (opcional).
 */

$errorId = $errorId ?? null;
$supportEmail = $supportEmail ?? null;

// Si headers ya se enviaron, evitamos warnings.
if (!headers_sent()) {
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Error interno del servidor</title>
    <style>
        :root {
            /* Paleta de colores - tema verde/teal suave */
            --color-primary: #2a9d8f;
            --color-primary-hover: #21867a;
            --color-primary-light: #e6f4f1;
            --color-text: #264653;
            --color-text-muted: #6b7f8a;
            --color-background: #f4f7f6;
            --color-surface: #ffffff;
            --color-border: #d9e2e0;
            --color-focus-ring: rgba(42, 157, 143, 0.25);
            --color-danger: #e76f51;

            /* Extras */
            --radius: 10px;
            --shadow: 0 10px 30px rgba(38, 70, 83, 0.08);
            --transition: 0.2s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--color-background);
            color: var(--color-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            line-height: 1.5;
        }

        main {
            width: 100%;
            max-width: 560px;
        }

        .error-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .error-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--color-primary-light);
            color: var(--color-primary);
            border-radius: 50%;
        }

        .error-icon svg {
            width: 36px;
            height: 36px;
        }

        .error-code {
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-text);
            margin-bottom: 0.75rem;
        }

        p {
            color: var(--color-text-muted);
            font-size: 0.975rem;
            margin-bottom: 1.5rem;
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.7rem 1.4rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: var(--radius);
            border: 1px solid transparent;
            text-decoration: none;
            cursor: pointer;
            transition: background var(--transition), color var(--transition),
                border-color var(--transition), box-shadow var(--transition);
        }

        .btn-primary {
            background: var(--color-primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--color-primary-hover);
        }

        .btn-primary:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px var(--color-focus-ring);
        }

        .btn-secondary {
            background: var(--color-surface);
            color: var(--color-text);
            border-color: var(--color-border);
        }

        .btn-secondary:hover {
            background: var(--color-primary-light);
            border-color: var(--color-primary);
            color: var(--color-primary-hover);
        }

        .btn-secondary:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px var(--color-focus-ring);
        }

        .error-meta {
            font-size: 0.825rem;
            color: var(--color-text-muted);
            border-top: 1px solid var(--color-border);
            padding-top: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            align-items: center;
        }

        .error-meta code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            background: var(--color-primary-light);
            color: var(--color-primary-hover);
            padding: 0.15rem 0.5rem;
            border-radius: 6px;
            font-size: 0.8rem;
        }

        .error-meta a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .error-meta a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .error-card {
                padding: 2rem 1.25rem;
            }

            h1 {
                font-size: 1.25rem;
            }

            .error-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main>
        <div class="error-card" role="alert" aria-live="polite">
            <div class="error-icon" aria-hidden="true">
                <!-- Icono de alerta -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                    <path
                        d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                </svg>
            </div>

            <div class="error-code">Error 500</div>
            <h1>Algo salió mal de nuestro lado</h1>
            <p>
                No pudimos procesar tu solicitud en este momento.
                El problema ya quedó registrado; intenta de nuevo en unos minutos.
            </p>

            <div class="error-actions">
                <a href="/" class="btn btn-primary">Volver al inicio</a>
                <a href="javascript:location.reload()" class="btn btn-secondary">Reintentar</a>
            </div>

            <div class="error-meta">
                <?php if ($errorId): ?>
                    <span>Si el problema persiste, mencioná este código a soporte:</span>
                    <code><?= htmlspecialchars($errorId, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></code>
                <?php else: ?>
                    <span>Si el problema persiste, contactá a soporte.</span>
                <?php endif; ?>

                <?php if ($supportEmail): ?>
                    <span>
                        <a href="mailto:<?= htmlspecialchars($supportEmail, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
                            <?= htmlspecialchars($supportEmail, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>
                        </a>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>

</html>