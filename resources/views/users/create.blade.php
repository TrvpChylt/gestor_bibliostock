@extends('layouts.app')

@section('title', 'Crear usuario — Gestor de Biblioteca')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <h1 class="text-xl font-bold text-slate-900 mb-4">Crear usuario</h1>

        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rol" class="block text-sm font-medium text-slate-700 mb-1">Rol</label>
                <select id="rol" name="rol" required
                        class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm bg-white">
                    <option value="">Selecciona un rol</option>
                    @foreach (\App\Models\User::ROLES as $rol)
                        <option value="{{ $rol }}" {{ old('rol') === $rol ? 'selected' : '' }}>
                            {{ ucfirst($rol) }}
                        </option>
                    @endforeach
                </select>
                @error('rol')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmar contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <a href="{{ route('libros.index') }}"
                   class="rounded-lg border border-stone-300 px-4 py-2 text-sm text-slate-700 hover:bg-stone-50">
                    Cancelar
                </a>
                <button type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    Guardar usuario
                </button>
            </div>
        </form>
    </div>
@endsection