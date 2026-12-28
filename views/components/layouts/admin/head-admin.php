<!DOCTYPE html>
<html lang="es-AR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/components/alerts.css">
    <link rel="stylesheet" href="/assets/css/components/alertJs.css">
    <link rel="stylesheet" href="/assets/css/components/header.css">
    <link rel="stylesheet" href="/assets/css/components/table.css">
    <link rel="stylesheet" href="/assets/css/components/filters.css">
    <link rel="stylesheet" href="/assets/css/admin/admin.css">
    <link rel="stylesheet" href="/assets/css/admin/create-update-employee.css">
    <link rel="stylesheet" href="/assets/css/admin/show-employee.css">
    <link rel="stylesheet" href="/assets/css/admin/general.css">
    <link rel="stylesheet" href="/assets/css/admin/cron/create-crons.css">
    <link rel="stylesheet" href="/assets/css/admin/cron/cron-panel.css">
    <link rel="stylesheet" href="/assets/css/admin/cron/history-info.css">

</head>

<body>
    <main>
        <?= view('components/partials/header') ?>
        <div>
            <?= view('components/partials/alerts') ?>
            <div id="toast-container"></div>