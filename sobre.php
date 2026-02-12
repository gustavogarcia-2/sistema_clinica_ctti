<?php
require_once __DIR__ . '/config/auth.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - Clinica Medica</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white">
                    <img class="h-10 w-10 rounded-xl object-contain" src="images/logo.png" alt="Logo da Clinica">
                </div>
                <div>
                    <div class="text-lg font-semibold">Clinica Medica</div>
                    <div class="text-xs text-slate-500">Cuidado completo e humanizado</div>
                </div>
            </div>
            <nav class="hidden items-center gap-6 text-sm font-semibold text-slate-600 md:flex">
                <a class="hover:text-emerald-600" href="index.php">Inicio</a>
                <a class="text-emerald-600" href="sobre.php">Sobre</a>
                <a class="hover:text-emerald-600" href="servicos.php">Servicos</a>
                <a class="hover:text-emerald-600" href="equipe.php">Equipe</a>
                <a class="hover:text-emerald-600" href="estrutura.php">Estrutura</a>
                <a class="hover:text-emerald-600" href="contato.php">Contato</a>
            </nav>
            <button id="mobileMenuButton" class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 md:hidden" type="button" aria-label="Abrir menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div class="flex items-center gap-3">
                <?php if (is_logged_in()): ?>
                    <a class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-emerald-700" href="sistema.php">Sistema</a>
                    <a class="rounded-lg border border-emerald-600 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50" href="logout.php">Sair</a>
                <?php else: ?>
                    <a class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-emerald-700" href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
        <div id="mobileMenu" class="hidden border-t border-slate-200 bg-white md:hidden">
            <div class="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-4 text-sm font-semibold text-slate-600">
                <a class="hover:text-emerald-600" href="index.php">Inicio</a>
                <a class="hover:text-emerald-600" href="sobre.php">Sobre</a>
                <a class="hover:text-emerald-600" href="servicos.php">Servicos</a>
                <a class="hover:text-emerald-600" href="equipe.php">Equipe</a>
                <a class="hover:text-emerald-600" href="estrutura.php">Estrutura</a>
                <a class="hover:text-emerald-600" href="contato.php">Contato</a>
            </div>
        </div>
    </header>

    <main>
        <section class="mx-auto max-w-6xl px-6 py-16">
            <div class="grid gap-10 md:grid-cols-2">
                <div>
                    <h1 class="text-3xl font-semibold">Nossa historia e compromisso</h1>
                    <p class="mt-4 text-sm text-slate-600">
                        Ha mais de 20 anos, a Clinica Medica atua com foco em cuidado integral,
                        tecnologia aplicada e equipes multidisciplinares. Nosso objetivo e oferecer
                        atendimento eficiente, seguro e humano para cada paciente.
                    </p>
                    <div class="mt-6 grid gap-3 text-sm text-slate-600">
                        <div>- Equipe integrada com especialistas de referencia</div>
                        <div>- Protocolos clinicos atualizados e padronizados</div>
                        <div>- Atendimento com foco em prevencao e acompanhamento</div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold">Nossos valores</h2>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        <div class="rounded-xl bg-slate-50 p-4">Humanizacao em cada etapa do cuidado.</div>
                        <div class="rounded-xl bg-slate-50 p-4">Transparencia e clareza nas orientacoes.</div>
                        <div class="rounded-xl bg-slate-50 p-4">Excelencia tecnica com atualizacao constante.</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-6xl px-6 py-16">
                <div class="grid gap-6 md:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="text-sm font-semibold text-emerald-600">Missao</div>
                        <p class="mt-2 text-sm text-slate-600">Garantir acesso a saude de qualidade, com experiencia segura.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="text-sm font-semibold text-emerald-600">Visao</div>
                        <p class="mt-2 text-sm text-slate-600">Ser referencia em atendimento clinico e inovacao digital.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="text-sm font-semibold text-emerald-600">Valores</div>
                        <p class="mt-2 text-sm text-slate-600">Etica, empatia, excelencia e colaboracao.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-4 px-6 py-8 md:flex-row md:items-center">
            <div class="text-sm text-slate-500">Clinica Medica - Todos os direitos reservados.</div>
            <div class="text-sm text-slate-500">contato@clinicamedica.com</div>
        </div>
    </footer>
    <script>
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>
