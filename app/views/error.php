<?php
declare(strict_types=1);

function renderErrorPage(int $code, string $baseUrl): void
{
    $message = $code === 404
        ? 'The page or student record could not be found.'
        : ($code === 405 ? 'This action is not available using this request method.' : 'Something went wrong while processing your request.');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1120">
        <title><?= htmlspecialchars((string) $code, ENT_QUOTES, 'UTF-8') ?> | Student Records</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/../css/style.css" rel="stylesheet">
    </head>
    <body class="error-page">
        <main class="error-card">
            <span class="error-code"><?= htmlspecialchars((string) $code, ENT_QUOTES, 'UTF-8') ?></span>
            <h1><?= $code === 404 ? 'Record not found' : 'Request could not be completed' ?></h1>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <a class="button button-primary" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/">Return to dashboard</a>
        </main>
    </body>
    </html>
    <?php
}

renderErrorPage((int) ($errorCode ?? http_response_code()), Config::baseUrl());
