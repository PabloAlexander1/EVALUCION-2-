<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar servicio - Taller Automotriz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark" style="background:#1b1f27;">
    <div class="container">
        <span class="navbar-brand mb-0 h1">🔧 Taller Automotriz</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white-50">
                Sesión: <strong class="text-white">{{ auth()->user()->name }}</strong>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="mb-0">Registrar servicio</h2>
                        <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary btn-sm">Volver al listado</a>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('servicios.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del servicio</label>
                            <input
                                type="text"
                                name="nombre"
                                id="nombre"
                                class="form-control @error('nombre') is-invalid @enderror"
                                value="{{ old('nombre') }}"
                                placeholder="Ej: Cambio de aceite">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea
                                name="descripcion"
                                id="descripcion"
                                rows="3"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                placeholder="Detalles del servicio (opcional)">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="precio" class="form-label">Precio (Bs)</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="precio"
                                    id="precio"
                                    class="form-control @error('precio') is-invalid @enderror"
                                    value="{{ old('precio') }}"
                                    placeholder="Ej: 150.00">
                                @error('precio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="duracion_estimada" class="form-label">Duración estimada (minutos)</label>
                                <input
                                    type="number"
                                    min="1"
                                    name="duracion_estimada"
                                    id="duracion_estimada"
                                    class="form-control @error('duracion_estimada') is-invalid @enderror"
                                    value="{{ old('duracion_estimada') }}"
                                    placeholder="Ej: 60">
                                @error('duracion_estimada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="estado" class="form-label">Estado</label>
                            <select
                                name="estado"
                                id="estado"
                                class="form-select @error('estado') is-invalid @enderror">
                                <option value="">-- Selecciona un estado --</option>
                                @foreach (['Disponible', 'No disponible', 'En mantenimiento'] as $opcion)
                                    <option value="{{ $opcion }}" {{ old('estado') === $opcion ? 'selected' : '' }}>
                                        {{ $opcion }}
                                    </option>
                                @endforeach
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Registrar servicio</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
