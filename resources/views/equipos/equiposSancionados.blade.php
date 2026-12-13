@extends('layouts.app')

@section('title', 'Sancionar Equipo')

@section('title-section', 'Sancionar Equipo')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/equipos/sancionados.css') }}">
@endsection

@section('content')
<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h1><i class="fas fa-gavel"></i> Sanción de Equipo</h1>
        </div>

        <div class="form-body">
            <form action="#" method="POST">
                @csrf

                <div class="form-group">
                    <label for="equipo">Equipo sancionado <span class="required">*</span></label>
                    <input type="text" id="equipo" name="equipo" value="{{ old('equipo') }}" required placeholder="Ej: Real Madrid">
                    @error('equipo') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tipo">Tipo de sanción <span class="required">*</span></label>
                        <select id="tipo" name="tipo" class="form-control" required>
                            <option value="">Selecciona una sanción</option>
                            <option value="amonestacion" {{ old('tipo') == 'amonestacion' ? 'selected' : '' }}>Amonestación</option>
                            <option value="puntos" {{ old('tipo') == 'puntos' ? 'selected' : '' }}>Pérdida de puntos</option>
                            <option value="suspension" {{ old('tipo') == 'suspension' ? 'selected' : '' }}>Suspensión</option>
                            <option value="multa" {{ old('tipo') == 'multa' ? 'selected' : '' }}>Multa económica</option>
                        </select>
                        @error('tipo') <div class="error-message">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="fecha">Fecha de aplicación <span class="required">*</span></label>
                        <input type="date" id="fecha" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required>
                        @error('fecha') <div class="error-message">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="puntos">Puntos a descontar</label>
                        <input type="number" id="puntos" name="puntos" value="{{ old('puntos', 0) }}" min="0" max="99">
                        @error('puntos') <div class="error-message">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="duracion">Duración (partidos)</label>
                        <input type="number" id="duracion" name="duracion" value="{{ old('duracion', 0) }}" min="0" max="99">
                        @error('duracion') <div class="error-message">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="motivo">Motivo <span class="required">*</span></label>
                    <textarea id="motivo" name="motivo" maxlength="500" rows="5" required placeholder="Describe el motivo de la sanción...">{{ old('motivo') }}</textarea>
                    <div class="character-counter"><span id="character-count">0</span>/500 caracteres</div>
                    @error('motivo') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-gavel"></i> Registrar sanción
                    </button>
                    <a href="{{ route('equipos.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        const motivo = document.getElementById('motivo');
        const contador = document.getElementById('character-count');

        function actualizarContador() {
            contador.textContent = motivo.value.length;
        }

        motivo.addEventListener('input', actualizarContador);
        actualizarContador();
    </script>
@endsection