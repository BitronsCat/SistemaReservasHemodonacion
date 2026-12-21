@extends ('layouts.main-layout')
@section ('page-title', 'Mis reservas')
@section ('content')

{{-- LIST ALL RESERVATIONS --}}
{{-- Si es un usuario: mostrar sus reservas. --}}
{{-- Si es un admin: mostrar todas las reservas y poder filtrar. --}}

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Mis reservas</h1>
        <a href="{{ route('reservas.create') }}" class="btn btn-danger">Reservar cita</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($reservas->isEmpty())
        <div class="alert alert-info">Todavía no tienes ninguna reserva.</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Notas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservas as $reserva)
                        <tr>
                            <td>{{ $reserva->fecha->format('d/m/Y') }}</td>
                            <td>{{ substr($reserva->hora, 0, 5) }}</td>
                            <td>{{ config('reservas.tipos.'.$reserva->type, $reserva->type) }}</td>
                            <td>
                                @php
                                    $color = match ($reserva->status) {
                                        'Confirmada' => 'success',
                                        'Pendiente' => 'warning',
                                        'Completada' => 'secondary',
                                        default => 'danger',
                                    };
                                @endphp
                                <span class="badge text-bg-{{ $color }}">{{ $reserva->status }}</span>
                            </td>
                            <td>{{ $reserva->descripcion ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection