<?php
require_once __DIR__ . '/config/auth.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinica Medica</title>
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
                <a class="hover:text-emerald-600" href="sobre.php">Sobre</a>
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
        <section class="relative overflow-hidden">
            <div class="mx-auto grid max-w-6xl gap-10 px-6 py-16 md:grid-cols-2">
                <div class="space-y-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Atendimento premium
                    </span>
                    <h1 class="text-4xl font-bold leading-tight md:text-5xl">
                        Saude moderna com equipe especializada e acolhimento real
                    </h1>
                    <p class="text-lg text-slate-600">
                        Consultas, exames e acompanhamento continuo em um unico lugar. Tecnologia,
                        agilidade e humanizacao para sua familia.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a class="rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-emerald-700" href="login.php">Acessar sistema</a>
                        <a class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-white" href="#servicos">Conhecer servicos</a>
                    </div>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="text-2xl font-bold text-emerald-600">20+</div>
                            <div class="text-xs text-slate-500">Anos de historia</div>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="text-2xl font-bold text-emerald-600">35</div>
                            <div class="text-xs text-slate-500">Especialidades</div>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="text-2xl font-bold text-emerald-600">98%</div>
                            <div class="text-xs text-slate-500">Satisfacao</div>
                        </div>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-lg">
                        <h2 class="text-xl font-semibold">Especialidades em destaque</h2>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            <li class="flex items-center justify-between">
                                <span>Clinica geral</span>
                                <span class="text-emerald-600">Disponivel</span>
                            </li>
                            <li class="flex items-center justify-between">
                                <span>Cardiologia</span>
                                <span class="text-emerald-600">Disponivel</span>
                            </li>
                            <li class="flex items-center justify-between">
                                <span>Pediatria</span>
                                <span class="text-emerald-600">Disponivel</span>
                            </li>
                            <li class="flex items-center justify-between">
                                <span>Ortopedia</span>
                                <span class="text-emerald-600">Disponivel</span>
                            </li>
                        </ul>
                        <div class="mt-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700">
                            Atendimento de segunda a sabado, 07h as 20h.
                        </div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-900 p-6 text-white shadow-lg">
                        <div class="text-sm text-slate-300">Central de agendamento</div>
                        <div class="mt-2 text-2xl font-semibold">(11) 3333-5555</div>
                        <div class="mt-4 text-sm text-slate-300">contato@clinicamedica.com</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-t border-slate-200 bg-slate-100/60">
            <div class="mx-auto max-w-6xl px-6 py-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-semibold text-slate-800">Nosso ambiente em destaque</h2>
                    <p class="text-sm text-slate-600">Imagens que representam nossa equipe e estrutura.</p>
                </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="grid gap-4 p-6 md:grid-cols-2 md:items-center">
                        <img class="h-56 w-full rounded-xl object-cover" src="images/imagem1.jpg" alt="Equipe medica">
                        <div>
                            <div class="text-sm font-semibold text-emerald-600">Equipe medica</div>
                            <div class="mt-2 text-lg font-semibold text-slate-800">Profissionais acolhedores e preparados</div>
                            <p class="mt-2 text-sm text-slate-600">
                                Nosso time multidisciplinar trabalha com protocolos atualizados e
                                atendimento humanizado para cada etapa do cuidado.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="grid gap-4 p-6 md:grid-cols-2 md:items-center">
                        <div class="md:order-2">
                            <img class="h-56 w-full rounded-xl object-cover" src="images/imagem2.jpg" alt="Clinica moderna">
                        </div>
                        <div class="md:order-1">
                            <div class="text-sm font-semibold text-emerald-600">Clinica moderna</div>
                            <div class="mt-2 text-lg font-semibold text-slate-800">Estrutura pensada para conforto</div>
                            <p class="mt-2 text-sm text-slate-600">
                                Ambientes amplos, tecnologia de apoio ao diagnostico e fluxos
                                organizados para reduzir tempo de espera.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>

        <section id="servicos" class="bg-white">
            <div class="mx-auto grid max-w-6xl gap-6 px-6 py-14 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold">Consultas rapidas</h3>
                    <p class="mt-2 text-sm text-slate-600">Agendamento digital e retorno rapido com medicos dedicados.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold">Equipe especializada</h3>
                    <p class="mt-2 text-sm text-slate-600">Profissionais experientes, com foco em cuidado integral.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold">Prontuario seguro</h3>
                    <p class="mt-2 text-sm text-slate-600">Historico organizado para apoiar melhores decisoes clinicas.</p>
                </div>
            </div>
        </section>

        <section class="border-t border-slate-200 bg-slate-50">
            <div class="mx-auto max-w-6xl px-6 py-16">
                <div class="mb-8">
                    <h3 class="text-xl font-semibold">Como funciona</h3>
                    <p class="mt-2 text-sm text-slate-600">Organizamos o atendimento em etapas simples e claras.</p>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="text-sm font-semibold text-emerald-600">1. Agendamento</div>
                        <p class="mt-2 text-sm text-slate-600">Escolha especialidade, medico e horario disponivel.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="text-sm font-semibold text-emerald-600">2. Atendimento</div>
                        <p class="mt-2 text-sm text-slate-600">Consulta com protocolos atualizados e orientacao completa.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="text-sm font-semibold text-emerald-600">3. Acompanhamento</div>
                        <p class="mt-2 text-sm text-slate-600">Retornos organizados e historico registrado no sistema.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-6 py-16">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-semibold">Unidades e localizacao</h3>
                    <p class="mt-2 text-sm text-slate-600">Atendimento em pontos estrategicos da cidade.</p>
                </div>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="contato.php">Ver enderecos</a>
            </div>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm font-semibold text-emerald-600">Centro</div>
                    <p class="mt-2 text-sm text-slate-600">Rua Central, 1000</p>
                    <p class="text-sm text-slate-500">Seg a sab, 07h as 20h</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm font-semibold text-emerald-600">Zona Sul</div>
                    <p class="mt-2 text-sm text-slate-600">Av Paulista, 2200</p>
                    <p class="text-sm text-slate-500">Seg a sex, 08h as 19h</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm font-semibold text-emerald-600">Zona Norte</div>
                    <p class="mt-2 text-sm text-slate-600">Av Norte, 780</p>
                    <p class="text-sm text-slate-500">Seg a sab, 07h as 18h</p>
                </div>
            </div>
        </section>

        <section class="border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-6xl px-6 py-16">
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <h3 class="text-2xl font-semibold">Perguntas frequentes</h3>
                        <p class="mt-2 text-sm text-slate-600">Informacoes essenciais para novos pacientes.</p>
                    </div>
                    <div class="space-y-4">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="text-sm font-semibold">Aceitam convenio?</div>
                            <p class="mt-1 text-sm text-slate-600">Sim, trabalhamos com os principais convenios.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="text-sm font-semibold">Como remarcar uma consulta?</div>
                            <p class="mt-1 text-sm text-slate-600">Entre em contato com a central ou use o painel.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="text-sm font-semibold">Quais documentos levar?</div>
                            <p class="mt-1 text-sm text-slate-600">Documento com foto, cartao do convenio e exames anteriores.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-6 py-16">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                    <h3 class="text-2xl font-semibold">Por que escolher a Clinica Medica?</h3>
                    <p class="mt-3 text-sm text-slate-600">
                        Estrutura moderna, atendimento agil e cuidado continuo. Nossa equipe trabalha em conjunto
                        para oferecer uma experiencia segura, clara e eficiente para cada paciente.
                    </p>
                    <div class="mt-6 grid gap-3 text-sm text-slate-600">
                        <div class="flex items-center gap-2">- Laboratorio parceiro e exames no mesmo local</div>
                        <div class="flex items-center gap-2">- Programas de prevencao e acompanhamento</div>
                        <div class="flex items-center gap-2">- Suporte ao paciente por telefone e online</div>
                    </div>
                </div>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-600 p-8 text-white shadow-lg">
                    <h3 class="text-2xl font-semibold">Agende sua consulta hoje</h3>
                    <p class="mt-3 text-sm text-emerald-100">
                        Nossa central atende de segunda a sabado com horarios flexiveis.
                    </p>
                    <a class="mt-6 inline-flex rounded-lg bg-white px-4 py-2 text-sm font-semibold text-emerald-700" href="login.php">Entrar no sistema</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-6xl gap-6 px-6 py-10 md:grid-cols-3">
            <div>
                <div class="text-sm font-semibold text-slate-800">Clinica Medica</div>
                <p class="mt-2 text-sm text-slate-500">Cuidado completo para sua familia.</p>
            </div>
            <div class="text-sm text-slate-500">
                <div class="font-semibold text-slate-800">Navegacao</div>
                <div class="mt-2 grid gap-1">
                    <a class="hover:text-emerald-600" href="sobre.php">Sobre</a>
                    <a class="hover:text-emerald-600" href="servicos.php">Servicos</a>
                    <a class="hover:text-emerald-600" href="equipe.php">Equipe</a>
                    <a class="hover:text-emerald-600" href="estrutura.php">Estrutura</a>
                    <a class="hover:text-emerald-600" href="contato.php">Contato</a>
                </div>
            </div>
            <div class="text-sm text-slate-500">
                <div class="font-semibold text-slate-800">Endereco</div>
                <div class="mt-2">Rua Central, 1000 - Sao Paulo</div>
                <div>contato@clinicamedica.com</div>
                <div>(11) 3333-5555</div>
            </div>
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
