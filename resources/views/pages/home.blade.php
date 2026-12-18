@extends ('layouts.main-layout')
@section ('page-title', 'Hemodonaciones')
@section ('content')

<style>
    :root {
        --hd-crimson: #9b1c31;
        --hd-deep: #5e0f1e;
        --hd-rose: #fbeff0;
        --hd-ink: #2b2226;
        --hd-line: #e6d3d6;
    }

    .hd-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: var(--hd-ink);
    }

    /* Hero */
    .hd-hero {
        background: var(--hd-crimson);
        color: #fff;
    }
    .hd-hero .hd-title { color: #fff; }
    .hd-hero .lead { max-width: 34rem; }
    .hd-btn-light {
        background: #fff;
        color: var(--hd-deep);
        font-weight: 600;
        border: 2px solid #fff;
    }
    .hd-btn-light:hover,
    .hd-btn-light:focus {
        background: var(--hd-rose);
        color: var(--hd-deep);
    }
    .hd-btn-outline {
        color: #fff;
        border: 2px solid rgba(255, 255, 255, .7);
        font-weight: 600;
    }
    .hd-btn-outline:hover,
    .hd-btn-outline:focus {
        background: rgba(255, 255, 255, .12);
        color: #fff;
        border-color: #fff;
    }
    .hd-hero-facts {
        background: var(--hd-deep);
        border-radius: .5rem;
        padding: 1.75rem;
    }
    .hd-fact + .hd-fact {
        border-top: 1px solid rgba(255, 255, 255, .22);
        margin-top: 1.1rem;
        padding-top: 1.1rem;
    }
    .hd-fact-number {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 2.4rem;
        font-weight: 700;
        line-height: 1;
    }

    /* Secciones */
    .hd-section-rose { background: var(--hd-rose); }
    .hd-col-rule {
        border-top: 3px solid var(--hd-crimson);
        padding-top: 1rem;
    }
    .hd-steps {
        list-style: none;
        counter-reset: paso;
        padding: 0;
        margin: 0;
    }
    .hd-steps li {
        counter-increment: paso;
        position: relative;
        padding-left: 3.25rem;
        padding-bottom: 1.5rem;
    }
    .hd-steps li::before {
        content: counter(paso);
        position: absolute;
        left: 0;
        top: 0;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        background: var(--hd-crimson);
        color: #fff;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hd-steps li:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 1.1rem;
        top: 2.5rem;
        bottom: .25rem;
        border-left: 2px solid var(--hd-line);
    }
    .hd-requisitos li {
        padding: .6rem 0;
        border-bottom: 1px solid var(--hd-line);
    }
    .hd-requisitos li:last-child { border-bottom: 0; }
    .hd-link {
        color: var(--hd-crimson);
        font-weight: 600;
    }
    .hd-link:hover { color: var(--hd-deep); }
    .hd-btn-primary {
        background: var(--hd-crimson);
        border-color: var(--hd-crimson);
        color: #fff;
        font-weight: 600;
    }
    .hd-btn-primary:hover,
    .hd-btn-primary:focus {
        background: var(--hd-deep);
        border-color: var(--hd-deep);
        color: #fff;
    }
    .hd-cta {
        background: var(--hd-deep);
        color: #fff;
    }
    .hd-cta .hd-title { color: #fff; }
</style>

{{-- HERO --}}
<section class="hd-hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h1 class="hd-title display-4 mb-3">Tu donación llega a quien la necesita</h1>
                <p class="lead mb-4">
                    Reserva tu cita en menos de un minuto y dona en una visita de unos 45 minutos.
                    Atendemos de lunes a viernes.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('reservas.create') }}" class="btn btn-lg hd-btn-light">Reservar cita</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-lg hd-btn-light">Crear cuenta y reservar</a>
                    @endauth
                    <a href="{{ route('requisitos') }}" class="btn btn-lg hd-btn-outline">Ver requisitos</a>
                </div>
                @guest
                    <p class="mt-3 mb-0">
                        ¿Ya tienes cuenta?
                        <a href="{{ route('login') }}" class="text-white fw-semibold">Inicia sesión</a>
                    </p>
                @endguest
            </div>

            <div class="col-lg-5">
                <dl class="hd-hero-facts mb-0">
                    <div class="hd-fact">
                        <dt class="hd-fact-number">10 min</dt>
                        <dd class="mb-0">dura la extracción de sangre.</dd>
                    </div>
                    <div class="hd-fact">
                        <dt class="hd-fact-number">45 min</dt>
                        <dd class="mb-0">la visita completa, con revisión médica y descanso.</dd>
                    </div>
                    <div class="hd-fact">
                        <dt class="hd-fact-number">2 meses</dt>
                        <dd class="mb-0">de intervalo mínimo entre una donación y la siguiente.</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

{{-- POR QUÉ DONAR --}}
<section class="py-5">
    <div class="container py-lg-3">
        <h2 class="hd-title h1 mb-4">Por qué hace falta tu sangre</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="hd-col-rule">
                    <h3 class="h5 fw-bold">No existe un sustituto</h3>
                    <p class="mb-0">La sangre no se fabrica: solo puede venir de personas que donan. Los hospitales la necesitan para operaciones, partos, accidentes y tratamientos contra el cáncer.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="hd-col-rule">
                    <h3 class="h5 fw-bold">Se necesita todo el año</h3>
                    <p class="mb-0">Los glóbulos rojos se conservan unas seis semanas, así que las reservas se agotan si las donaciones se paran. Por eso importa donar con regularidad.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="hd-col-rule">
                    <h3 class="h5 fw-bold">Una donación, varios usos</h3>
                    <p class="mb-0">Cada donación se separa en glóbulos rojos, plasma y plaquetas, y cada componente puede ir a un paciente distinto.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CÓMO ES LA DONACIÓN --}}
<section class="hd-section-rose py-5">
    <div class="container py-lg-3">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="hd-title h1 mb-3">Así es tu visita</h2>
                <p>Desde que llegas hasta que te vas pasa menos de una hora. Si es tu primera vez, el personal te guía en cada paso.</p>
            </div>
            <div class="col-lg-7">
                <ol class="hd-steps">
                    <li>
                        <h3 class="h5 fw-bold mb-1">Reserva tu cita</h3>
                        <p class="mb-0">Elige día y franja horaria desde tu cuenta. Puedes cambiarla o cancelarla en Mis reservas.</p>
                    </li>
                    <li>
                        <h3 class="h5 fw-bold mb-1">Registro y revisión médica</h3>
                        <p class="mb-0">Presentas tu DNI, respondes un cuestionario de salud y te miden la tensión y la hemoglobina.</p>
                    </li>
                    <li>
                        <h3 class="h5 fw-bold mb-1">Extracción</h3>
                        <p class="mb-0">Donas sentado o tumbado durante unos 10 minutos, con material estéril de un solo uso.</p>
                    </li>
                    <li>
                        <h3 class="h5 fw-bold mb-1">Descanso</h3>
                        <p class="mb-0">Tomas un refrigerio y reposas unos minutos antes de irte.</p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- REQUISITOS --}}
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <h2 class="hd-title h1 mb-3">¿Puedo donar?</h2>
                <p>Estos son los requisitos básicos. La revisión médica del día de la donación confirma si puedes hacerlo.</p>
                <a href="{{ route('requisitos') }}" class="hd-link">Consulta todos los requisitos y preguntas frecuentes</a>
            </div>
            <div class="col-lg-7">
                <ul class="hd-requisitos list-unstyled mb-0">
                    <li>Tener entre 18 y 65 años.</li>
                    <li>Pesar más de 50 kg.</li>
                    <li>Encontrarte bien de salud el día de la donación.</li>
                    <li>Haber dejado pasar al menos dos meses desde tu última donación.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- HORARIO Y CONTACTO --}}
<section class="hd-section-rose py-5">
    <div class="container py-lg-3">
        <h2 class="hd-title h1 mb-4">Dónde y cuándo</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="hd-col-rule">
                    <h3 class="h5 fw-bold">Horario de donación</h3>
                    <p class="mb-1">Lunes a viernes</p>
                    <p class="mb-1">Mañanas: 9:00 a 14:00</p>
                    <p class="mb-0">Tardes: 16:00 a 20:00</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="hd-col-rule">
                    <h3 class="h5 fw-bold">Cómo llegar</h3>
                    <p class="mb-1">Calle de la Donación, 12</p>
                    <p class="mb-1">Teléfono: 900 000 000</p>
                    <p class="mb-2">Correo: info@gotaagota.test</p>
                    <a href="{{ route('quienes-somos') }}" class="hd-link">Ver página de contacto</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LLAMADA FINAL --}}
<section class="hd-cta py-5">
    <div class="container py-lg-3 text-center">
        <h2 class="hd-title h1 mb-3">Reserva tu próxima donación</h2>
        <p class="mb-4">Elige la franja que mejor te venga y recibe tu cita confirmada al momento.</p>
        @auth
            <a href="{{ route('reservas.create') }}" class="btn btn-lg hd-btn-light">Reservar cita</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-lg hd-btn-light">Crear cuenta y reservar</a>
        @endauth
    </div>
</section>

@endsection