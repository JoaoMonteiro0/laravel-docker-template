
<x-layouts.app>
    <x-slot:title>
        Início | Laravel Template
    </x-slot:title>

    <section class="bg-light py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge text-bg-primary mb-3">
                        Laravel + Docker + Bootstrap
                    </span>

                    <h1 class="display-4 fw-bold">
                        A tua próxima aplicação começa aqui.
                    </h1>

                    <p class="lead text-secondary mt-3">
                        Um ambiente de desenvolvimento reutilizável,
                        preparado para criar aplicações Laravel.
                    </p>

                    <a href="#sobre" class="btn btn-primary btn-lg mt-3">
                        Saber mais
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="sobre" class="container py-5">
        <h2 class="fw-bold">Tecnologias</h2>

        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Laravel</h5>
                        <p class="card-text">
                            Backend, rotas, controladores e Blade.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Bootstrap</h5>
                        <p class="card-text">
                            Interface responsiva e componentes visuais.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Docker</h5>
                        <p class="card-text">
                            Ambiente isolado com PHP e MySQL.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
