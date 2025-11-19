<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CV — Deyvid Durakov</title>

    <!-- Fonte bonita e legível -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Tailwind via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'ui-sans-serif', 'system-ui']
                },
                boxShadow: {
                    glow: '0 0 0 1px rgba(59,130,246,.35), 0 10px 30px -10px rgba(59,130,246,.35)',
                },
                backgroundImage: {
                    'grid-faint': 'linear-gradient(rgba(0,0,0,.04) 1px, transparent 1px), linear-gradient(90deg, rgba(0,0,0,.04) 1px, transparent 1px)',
                },
                backgroundSize: {
                    'grid-10': '22px 22px'
                },
                keyframes: {
                    float: {
                        '0%,100%': {
                            transform: 'translateY(0)'
                        },
                        '50%': {
                            transform: 'translateY(-6px)'
                        }
                    },
                    shimmer: {
                        '0%': {
                            backgroundPosition: '-200% 0'
                        },
                        '100%': {
                            backgroundPosition: '200% 0'
                        }
                    },
                    pulseDot: {
                        '0%': {
                            transform: 'scale(1)',
                            opacity: 1
                        },
                        '50%': {
                            transform: 'scale(1.25)',
                            opacity: .6
                        },
                        '100%': {
                            transform: 'scale(1)',
                            opacity: 1
                        }
                    },
                    fadeInUp: {
                        '0%': {
                            opacity: 0.2,
                            transform: 'translateY(14px)'
                        },
                        '100%': {
                            opacity: 1,
                            transform: 'translateY(0)'
                        }
                    },
                },
                animation: {
                    float: 'float 6s ease-in-out infinite',
                    shimmer: 'shimmer 3.5s linear infinite',
                    pulseDot: 'pulseDot 1.8s ease-in-out infinite',
                    fadeInUp: 'fadeInUp .6s ease-out both',
                },
            },
        },
    }
    </script>

    <!-- Tipografia MAIOR + Regras de impressão específicas para A4 -->
    <style>
    /* aumenta a base: tudo em rem cresce */
    html {
        font-size: 18px;
    }

    @media (min-width: 640px) {
        html {
            font-size: 19px;
        }
    }

    @media (min-width: 1024px) {
        html {
            font-size: 20px;
        }
    }

    @page {
        size: A4;
        margin: 12mm;
    }

    @media print {
        html {
            font-size: 18px;
        }

        /* legível no PDF */
        * {
            animation: none !important;
            transition: none !important;
        }

        .no-print {
            display: none !important;
        }

        .print-bg-white {
            background: #fff !important;
        }

        .print-text-black {
            color: #000 !important;
        }

        .print-shadow-none {
            box-shadow: none !important;
        }

        .avoid-break {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        img {
            max-width: 100% !important;
            height: auto !important;
        }
    }

    .profile-img {
        background-image: url('IMG_5096.jpg');
        background-size: cover;
        background-position: center;
    }
    </style>
</head>

<body class="antialiased bg-slate-100 print:bg-white">

    <!-- Canvas A4 (100vw x proporção A4) -->
    <main
        class="w-screen aspect-[210/297] mx-auto overflow-hidden relative print:bg-white print-text-black print-shadow-none">
        <!-- Fundo -->
        <div aria-hidden="true"
            class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-blue-50 print-bg-white"></div>
        <div aria-hidden="true" class="absolute inset-0 bg-grid-faint bg-grid-10 opacity-40 pointer-events-none"></div>
        <div aria-hidden="true" class="absolute -inset-20 blur-3xl opacity-50" id="bgBlob"></div>

        <!-- Conteúdo -->
        <div
            class="relative h-full p-6 sm:p-8 lg:p-10 grid grid-cols-12 gap-6 lg:gap-8 [--card:theme(colors.white)] [--muted:theme(colors.slate.600)] print:bg-white">
            <!-- Coluna Esquerda (Perfil) -->
            <aside
                class="col-span-12 md:col-span-4 bg-white/80 backdrop-blur rounded-2xl shadow-glow border border-slate-200 print:bg-white print:border-black/10 print-shadow-none">
                <div class="p-6 lg:p-7">
                    <!-- Avatar + Nome -->
                    <div class="flex items-center gap-4">
                        <div class="size-20 rounded-full from-blue-600 to-indigo-500
                          ring-4 ring-white shadow-md grid place-items-center text-white
                          font-extrabold text-4xl animate-float print:shadow-none profile-img"
                            aria-label="Foto de perfil"></div>
                        <div>
                            <h1 class="text-3xl font-extrabold leading-tight">Deyvid Durakov</h1>
                            <p class="text-sm text-slate-600">Estudante • Eng. Informática • Programador</p>
                        </div>
                    </div>

                    <!-- Contactos -->
                    <section class="mt-6 space-y-3 avoid-break">
                        <h2 class="text-base font-semibold tracking-wide text-slate-500 uppercase">Contacto</h2>
                        <div class="grid grid-cols-1 gap-2 text-base">
                            <div class="flex items-start gap-3">
                                <span class="mt-1 size-2.5 rounded-full bg-blue-600 animate-pulseDot"></span>
                                <div>
                                    <p class="font-medium">Telefone</p>
                                    <p class="text-slate-600">965 311 173</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 size-2.5 rounded-full bg-blue-600 animate-pulseDot"></span>
                                <div>
                                    <p class="font-medium">Email</p>
                                    <p class="text-slate-600 break-all">
                                        <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                            data-cfemail="b2d6d7cbc4dbd680828287d6c7c0d3d9ddc4f2d5dfd3dbde9cd1dddf">[email&#160;protected]</a>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 size-2.5 rounded-full bg-blue-600 animate-pulseDot"></span>
                                <div>
                                    <p class="font-medium">Morada</p>
                                    <p class="text-slate-600">Praceta Maria José Pinheiro nº8 1ºE<br />8800-466 Tavira
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 size-2.5 rounded-full bg-blue-600 animate-pulseDot"></span>
                                <div>
                                    <p class="font-medium">Data de nascimento</p>
                                    <p class="text-slate-600">04/11/2005</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 size-2.5 rounded-full bg-blue-600 animate-pulseDot"></span>
                                <div>
                                    <p class="font-medium">Portfólio de programador</p>
                                    <p class="text-slate-600">
                                        <a href="https://nowaygamers.pt/deyvid" target="_blank"
                                            rel="noopener noreferrer"
                                            class="underline underline-offset-2 hover:no-underline text-blue-700 hover:text-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-400 rounded-sm break-all">https://nowaygamers.pt/deyvid</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Educação -->
                    <section class="mt-7 space-y-3 avoid-break">
                        <h2 class="text-base font-semibold tracking-wide text-slate-500 uppercase">Educação</h2>
                        <div class="rounded-xl border border-slate-200 p-4 bg-white/60">
                            <p class="text-base font-semibold">Engenharia Informática</p>
                            <p class="text-sm text-slate-600">Universidade do Algarve — Gambelas</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 p-4 bg-white/60">
                            <p class="text-base font-semibold">Ciências</p>
                            <p class="text-sm text-slate-600">Escola Secundária Dr. Jorge Augusto Correia</p>
                        </div>
                    </section>

                    <!-- Atividades -->
                    <section class="mt-7 space-y-3 avoid-break">
                        <h2 class="text-base font-semibold tracking-wide text-slate-500 uppercase">Atividades Extra</h2>
                        <ul class="text-base text-slate-700 space-y-2">
                            <li class="flex items-center gap-2">
                                <span class="size-1.5 rounded-full bg-slate-400"></span> Kyoo Soku
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="size-1.5 rounded-full bg-slate-400"></span> Web Developer Full Stack
                            </li>
                        </ul>
                    </section>

                    <!-- Línguas -->
                    <section class="mt-7 space-y-4 avoid-break">
                        <h2 class="text-base font-semibold tracking-wide text-slate-500 uppercase">Línguas</h2>

                        <div class="space-y-3">
                            <!-- PT -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <img class="w-5 h-5 rounded-sm ring-1 ring-black/10"
                                            src="https://flagcdn.com/w40/pt.png" alt="Português">
                                        <p class="text-base font-medium">Português</p>
                                    </div>
                                    <span class="text-sm text-slate-500">Nativo</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-slate-200 overflow-hidden">
                                    <div
                                        class="h-full w-[100%] bg-gradient-to-r from-blue-600 via-indigo-500 to-blue-600 animate-shimmer bg-[length:200%_100%]">
                                    </div>
                                </div>
                            </div>
                            <!-- BG -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <img class="w-5 h-5 rounded-sm ring-1 ring-black/10"
                                            src="https://flagcdn.com/w40/bg.png" alt="Búlgaro">
                                        <p class="text-base font-medium">Búlgaro</p>
                                    </div>
                                    <span class="text-sm text-slate-500">Nativo</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-slate-200 overflow-hidden">
                                    <div
                                        class="h-full w-[100%] bg-gradient-to-r from-blue-600 via-indigo-500 to-blue-600 animate-shimmer bg-[length:200%_100%]">
                                    </div>
                                </div>
                            </div>
                            <!-- EN -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <img class="w-5 h-5 rounded-sm ring-1 ring-black/10"
                                            src="https://flagcdn.com/w40/gb.png" alt="Inglês">
                                        <p class="text-base font-medium">Inglês</p>
                                    </div>
                                    <span class="text-sm text-slate-500">Intermediário-Avançado</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-slate-200 overflow-hidden">
                                    <div
                                        class="h-full w-[85%] bg-gradient-to-r from-blue-600 via-indigo-500 to-blue-600 animate-shimmer bg-[length:200%_100%]">
                                    </div>
                                </div>
                            </div>
                            <!-- ES -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <img class="w-5 h-5 rounded-sm ring-1 ring-black/10"
                                            src="https://flagcdn.com/w40/es.png" alt="Espanhol">
                                        <p class="text-base font-medium">Espanhol</p>
                                    </div>
                                    <span class="text-sm text-slate-500">Básico</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-slate-200 overflow-hidden">
                                    <div
                                        class="h-full w-[45%] bg-gradient-to-r from-blue-600 via-indigo-500 to-blue-600 animate-shimmer bg-[length:200%_100%]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Soft skills -->
                    <section class="mt-7 avoid-break">
                        <h2 class="text-base font-semibold tracking-wide text-slate-500 uppercase">Sobre mim</h2>
                        <p class="mt-2 text-base text-slate-700">
                            Sou simpático, dedicado e responsável. Gosto de resolver problemas,
                            aprender rápido e entregar qualidade, seja no atendimento, supervisão
                            de equipas ou a programar.
                        </p>
                    </section>
                </div>
            </aside>

            <!-- Coluna Direita (Conteúdo principal) -->
            <section class="col-span-12 md:col-span-8 flex flex-col gap-6 md:gap-7">
                <!-- Headline -->
                <header
                    class="bg-white/80 backdrop-blur border border-slate-200 rounded-2xl shadow-glow p-6 lg:p-7 print:bg-white print:border-black/10 print-shadow-none">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h2 class="text-4xl lg:text-5xl font-extrabold leading-tight">Experiência de Trabalho</h2>
                            <p class="text-slate-700">Hospitalidade • Retalho & Supervisão • Desenvolvimento Web</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-50 text-blue-700 border border-blue-200 animate-fadeInUp">Atendimento</span>
                            <span
                                class="px-3 py-1 rounded-full text-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 animate-fadeInUp [animation-delay:.08s]">Gestão</span>
                            <span
                                class="px-3 py-1 rounded-full text-sm font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 animate-fadeInUp [animation-delay:.16s]">Tech</span>
                        </div>
                    </div>
                </header>

                <!-- Timeline -->
                <div
                    class="relative bg-white/80 backdrop-blur border border-slate-200 rounded-2xl shadow-glow p-6 lg:p-7 print:bg-white print:border-black/10 print-shadow-none">
                    <div
                        class="absolute left-5 top-6 bottom-6 w-px bg-gradient-to-b from-blue-200 via-slate-200 to-transparent">
                    </div>

                    <ol class="space-y-6">
                        <!-- Casa das Madeiras Riza -->
                        <li class="relative pl-10 animate-fadeInUp avoid-break">
                            <span
                                class="absolute left-[14px] top-2 size-3 rounded-full bg-blue-600 ring-4 ring-white shadow"></span>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xl font-semibold">Coordenador de Loja e Suporte Técnico —
                                    <span class="font-bold">Casa das
                                        Madeiras
                                        Riza</span>
                                </p>
                                <span
                                    class="text-sm px-2 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200">Nov
                                    2021 — Out 2025</span>
                            </div>
                            <p class="text-base text-slate-700 mt-1">
                                Gerenciamento e venda em loja, organização de stock e encomendas, faturação, website,
                                sistema de
                                gerenciamento de stock e supervisão de lojas.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">POS & Faturação</span>
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Gestão de Stock</span>
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Supervisão</span>
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Website</span>
                            </div>
                        </li>

                        <!-- Quinta dos Eventos -->
                        <li class="relative pl-10 animate-fadeInUp avoid-break [animation-delay:.06s]">
                            <span
                                class="absolute left-[14px] top-2 size-3 rounded-full bg-emerald-600 ring-4 ring-white shadow"></span>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xl font-semibold">Empregado de mesa — <span class="font-bold">Quinta dos
                                        Eventos</span></p>
                                <span
                                    class="text-sm px-2 py-1 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Ago
                                    2023 — Atualidade (ocasional)</span>
                            </div>
                            <p class="text-base text-slate-700 mt-1">
                                Serviço em eventos, coordenação com a equipa, foco em qualidade e eficiência.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Eventos</span>
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Atendimento</span>
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Trabalho em
                                    Equipa</span>
                            </div>
                        </li>

                        <!-- Pizzaria Passione -->
                        <li class="relative pl-10 animate-fadeInUp avoid-break [animation-delay:.12s]">
                            <span
                                class="absolute left-[14px] top-2 size-3 rounded-full bg-orange-500 ring-4 ring-white shadow"></span>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xl font-semibold">Empregado de mesa — <span class="font-bold">Pizzaria
                                        Passione</span></p>
                                <span
                                    class="text-sm px-2 py-1 rounded bg-orange-50 text-orange-700 border border-orange-200">Jun
                                    — Set 2022 & 2023</span>
                            </div>
                            <p class="text-base text-slate-700 mt-1">
                                Atendimento, registo de pedidos, apoio ao serviço e experiência com horários de época.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Restauro</span>
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Rapidez</span>
                                <span class="text-[18px] px-2 py-1 rounded-full border bg-white">Comunicação</span>
                            </div>
                        </li>
                    </ol>
                </div>

                <!-- Secção Tech -->
                <div class="grid sm:grid-cols-2 gap-6">
                    <!-- Card 1 -->
                    <article
                        class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white/80 backdrop-blur pb-2 px-6 shadow-glow print:bg-white print:border-black/10 print-shadow-none">
                        <!-- Header com fundo sólido e conteúdo por cima -->
                        <div class="relative -mx-6 px-6 pt-3 pb-4 rounded-t-2xl overflow-hidden">
                            <div aria-hidden="true" class="absolute inset-0 bg-indigo-200/20 z-0"></div>
                            <div class="relative z-10">
                                <h3 class="text-xl font-semibold text-slate-900">Trabalho</h3>
                                <p class="mt-1 text-base text-slate-900/80">
                                    Experiência sólida em atendimento, supervisão e rotinas de loja.
                                </p>
                            </div>
                        </div>

                        <!-- Corpo -->
                        <ul class="mt-4 text-base text-slate-700 space-y-2">
                            <li class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-slate-400"></span>
                                Trabalho em equipa • Comunicação</li>
                            <li class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-slate-400"></span>
                                Organização • Responsabilidade</li>
                            <li class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-slate-400"></span>
                                Foco no cliente</li>
                        </ul>
                    </article>

                    <!-- Card 2 -->
                    <article
                        class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white/80 backdrop-blur pb-2 px-6 shadow-glow print:bg-white print:border-black/10 print-shadow-none">
                        <!-- Header com fundo sólido e conteúdo por cima -->
                        <div class="relative -mx-6 px-6 pt-3 pb-4 rounded-t-2xl overflow-hidden">
                            <div aria-hidden="true" class="absolute inset-0 bg-indigo-200/20 z-0"></div>
                            <div class="relative z-10">
                                <h3 class="text-xl font-semibold text-slate-900">Desenvolvimento Web</h3>
                                <p class="mt-1 text-base text-slate-900/80">
                                    Crio sites e pequenos sistemas com foco em desempenho e UX.
                                </p>
                            </div>
                        </div>

                        <!-- Corpo -->
                        <ul class="mt-4 text-base text-slate-700 space-y-2">
                            <li class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-slate-400"></span>
                                HTML • CSS • JS</li>
                            <li class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-slate-400"></span>
                                Tailwind CSS</li>
                            <li class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-slate-400"></span>
                                Integração de sistemas e automações simples</li>
                        </ul>
                    </article>
                </div>



                <!-- Rodapé assinatura -->
                <footer class="mt-auto text-sm text-slate-600 text-right">
                    Atualizado em <span class="font-medium" id="today"></span>
                </footer>
            </section>
        </div>
    </main>

    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script>
    // Data "Atualizado em"
    const todayEl = document.getElementById('today');
    const d = new Date();
    const fmt = new Intl.DateTimeFormat('pt-PT', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
    if (todayEl) todayEl.textContent = fmt.format(d);

    // Blob de fundo dinâmico
    const blob = document.getElementById('bgBlob');

    function paintBlob(hue = 220) {
        blob.style.background = `radial-gradient(600px 300px at 70% 20%, hsla(${hue},90%,70%,.35), transparent 60%),
radial-gradient(420px 260px at 20% 80%, hsla(${(hue+40)%360},90%,70%,.30), transparent 60%),
radial-gradient(380px 220px at 90% 85%, hsla(${(hue+300)%360},90%,70%,.25), transparent 60%)`;
    }
    paintBlob();
    </script>
</body>

</html>