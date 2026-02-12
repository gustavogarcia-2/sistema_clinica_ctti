<?php
require_once __DIR__ . '/config/auth.php';

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($usuario === AUTH_USER && $senha === AUTH_PASS) {
        $_SESSION['logged_in'] = true;
        header('Location: sistema.php');
        exit;
    }

    $mensagem = 'Usuario ou senha invalidos.';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Clinica</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <div class="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-6">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-lg">
            <div class="mb-6">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                    Acesso restrito
                </div>
                <h1 class="text-2xl font-semibold">Login do sistema</h1>
                <p class="text-sm text-slate-500">Entre para acessar o painel completo da clinica.</p>
            </div>
            <?php if ($mensagem): ?>
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>
            <form method="post" class="space-y-4">
                <div>
                    <label class="text-sm font-semibold" for="usuario">Usuario</label>
                    <input class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100" type="text" id="usuario" name="usuario" required>
                </div>
                <div>
                    <label class="text-sm font-semibold" for="senha">Senha</label>
                    <input class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100" type="password" id="senha" name="senha" required>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-emerald-700" type="submit">Entrar</button>
                    <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="index.php">Voltar</a>
                </div>
            </form>
            <p class="mt-4 text-xs text-slate-400">Padrao: usuario admin, senha 1234.</p>
        </div>
    </div>
</body>
</html>