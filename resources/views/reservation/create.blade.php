@extends ('layouts.main-layout')
@section ('page-title', 'Reservar cita')
@section ('content')

{{-- CREATE RESERVATION --}}
{{-- Usuarios y admins --}}

<div class="container py-5">
    <h1 class="mb-2">Reservar cita</h1>
    <p class="text-muted mb-4">
        Elige el día y la franja que mejor te venga. Cada cita dura {{ config('reservas.duracion') }} minutos.
    </p>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">

            {{-- Paso 1: elegir el día (recarga la página con las franjas de ese día) --}}
            <form method="GET" action="{{ route('reservas.create') }}" class="mb-4">
                <label for="fecha" class="form-label fw-semibold">1. Elige el día</label>
                <div class="d-flex gap-2">
                    <input type="date" id="fecha" name="fecha"
                           class="form-control" style="max-width: 14rem;"
                           value="{{ $fecha->toDateString() }}"
                           min="{{ $minFecha }}" max="{{ $maxFecha }}"
                           onchange="this.form.submit()">
                    <button type="submit" class="btn btn-outline-secondary">Ver franjas</button>
                </div>
                <div class="form-text">
                    Atendemos de lunes a viernes. Puedes reservar hasta con {{ config('reservas.dias_antelacion_max') }} días de antelación.
                </div>
            </form>

            @if (! $diaReservable)
                <div class="alert alert-info">
                    No hay citas disponibles el {{ $fecha->format('d/m/Y') }}. Elige un día laborable dentro del plazo.
                </div>
            @elseif (! $franjas->contains('disponible', true))
                <div class="alert alert-warning">
                    No quedan franjas libres el {{ $fecha->format('d/m/Y') }}. Prueba con otro día.
                </div>
            @else

                {{-- Paso 2: elegir franja y datos de la cita --}}
                <form method="POST" action="{{ route('reservas.store') }}">
                    @csrf
                    <input type="hidden" name="fecha" value="{{ $fecha->toDateString() }}">

                    <p class="fw-semibold mb-2">2. Elige la franja del {{ $fecha->format('d/m/Y') }}</p>

                    @php
                        $grupos = $franjas->groupBy(fn ($f) => $f['hora'] < '15:00' ? 'Mañana' : 'Tarde');
                    @endphp

                    @foreach ($grupos as $nombre => $grupo)
                        <p class="small text-muted mb-2">{{ $nombre }}</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach ($grupo as $f)
                                @php $id = 'hora-'.str_replace(':', '', $f['hora']); @endphp
                                <input type="radio" class="btn-check" name="hora"
                                       id="{{ $id }}" value="{{ $f['hora'] }}" autocomplete="off"
                                       @checked(old('hora') === $f['hora'])
                                       @disabled(! $f['disponible'])
                                       required>
                                <label class="btn btn-outline-danger" for="{{ $id }}">
                                    {{ $f['hora'] }}
                                    @if (! $f['disponible'])
                                        <small class="d-block">No disponible</small>
                                    @elseif ($f['libres'] <= 2)
                                        <small class="d-block">Quedan {{ $f['libres'] }}</small>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    @endforeach

                    <div class="mb-3 mt-4">
                        <label for="type" class="form-label fw-semibold">3. Tipo de cita</label>
                        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="" disabled @selected(! old('type'))>Selecciona una opción</option>
                            @foreach ($tipos as $valor => $texto)
                                <option value="{{ $valor }}" @selected(old('type') === $valor)>{{ $texto }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-semibold">Notas (opcional)</label>
                        <textarea id="descripcion" name="descripcion" rows="3" maxlength="255"
                                  class="form-control @error('descripcion') is-invalid @enderror"
                                  placeholder="Por ejemplo: es mi primera donación">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg">Confirmar reserva</button>
                </form>
            @endif
        </div>
    </div>
</div>

@endsection