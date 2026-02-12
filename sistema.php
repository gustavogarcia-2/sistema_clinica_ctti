<?php
require_once __DIR__ . '/config/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema - Clinica</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <?php require_once __DIR__ . '/config/admin_header.php'; ?>
    <div class="mx-auto max-w-6xl px-6 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Sistema da Clinica</h1>
                <p class="text-sm text-slate-500">Gerencie pacientes, medicos e consultas.</p>
            </div>
            <div class="flex gap-3">
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-white" href="index.php">Site</a>
                <a class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-emerald-700" href="logout.php">Sair</a>
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <a class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md" href="pacientes/listar_pacientes.php">
                <div class="text-sm text-emerald-600 font-semibold">Pacientes</div>
                <div class="mt-2 text-lg font-semibold">Cadastro e historico</div>
                <p class="mt-2 text-sm text-slate-500">Dados pessoais, contato e identificacao.</p>
            </a>
            <a class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md" href="medicos/listar_medicos.php">
                <div class="text-sm text-emerald-600 font-semibold">Medicos</div>
                <div class="mt-2 text-lg font-semibold">Equipe clinica</div>
                <p class="mt-2 text-sm text-slate-500">Especialidades e registros profissionais.</p>
            </a>
            <a class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md" href="consultas/listar_consultas.php">
                <div class="text-sm text-emerald-600 font-semibold">Consultas</div>
                <div class="mt-2 text-lg font-semibold">Agenda e registros</div>
                <p class="mt-2 text-sm text-slate-500">Historico clinico completo por paciente.</p>
            </a>
        </div>
    </div>
</body>
</html>