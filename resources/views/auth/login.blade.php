@extends('layouts.app')

@section('title', 'Acceso — Gestor de Biblioteca')

@section('content')
    @php
        $abrirRegistro = old('name') !== null || old('rol') !== null;
    @endphp

    <div class="max-w-md mx-auto bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        {{-- Selector de pestañas --}}
        <div class="grid grid-cols-2 gap-2 p-1 bg-stone-100 rounded-lg mb-6">
            <button type="button"
                    id="tab-login"
                    onclick="mostrarTab('login')"
                    class="py-2 text-sm font-medium rounded-md transition {{ ! $abrirRegistro ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Iniciar sesión
            </button>
            <button type="button"
                    id="tab-register"
                    onclick="mostrarTab('register')"
                    class="py-2 text-sm font-medium rounded-md transition {{ $abrirRegistro ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Crear usuario
            </button>
        </div>

        {{-- Formulario de inicio de sesión --}}
        <div id="panel-login" class="{{ $abrirRegistro ? 'hidden' : '' }}">
            <h1 class="text-xl font-bold text-slate-900 mb-4">Iniciar sesión</h1>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="login_email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                    <input type="email"
                           id="login_email"
                           name="email"
                           value="{{ ! $abrirRegistro ? old('email') : '' }}"
                           required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-slate-800">
                    @if (! $abrirRegistro)
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="login_password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
                    <input type="password"
                           id="login_password"
                           name="password"
                           required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-slate-800">
                    @if (! $abrirRegistro)
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition">
                    Entrar
                </button>
            </form>
        </div>

        {{-- Formulario para crear usuario desde el acceso --}}
        <div id="panel-register" class="{{ $abrirRegistro ? '' : 'hidden' }}">
            <h1 class="text-xl font-bold text-slate-900 mb-4">Crear usuario</h1>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="reg_name" class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
                    <input type="text"
                           id="reg_name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-slate-800">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reg_email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                    <input type="email"
                           id="reg_email"
                           name="email"
                           value="{{ $abrirRegistro ? old('email') : '' }}"
                           required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-slate-800">
                    @if ($abrirRegistro)
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="reg_rol" class="block text-sm font-medium text-slate-700 mb-1">Rol</label>
                    <select id="reg_rol"
                            name="rol"
                            required
                            class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm bg-white focus:outline-none focus:border-slate-800">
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
                    <label for="reg_password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
                    <input type="password"
                           id="reg_password"
                           name="password"
                           required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-slate-800">
                    @if ($abrirRegistro)
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="reg_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmar contraseña</label>
                    <input type="password"
                           id="reg_password_confirmation"
                           name="password_confirmation"
                           required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-slate-800">
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-400 transition">
                    Crear usuario e ingresar
                </button>
            </form>
        </div>
    </div>

    <script>
        function mostrarTab(tab) {
            const panelLogin = document.getElementById('panel-login');
            const panelRegister = document.getElementById('panel-register');
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');

            const esLogin = tab === 'login';

            panelLogin.classList.toggle('hidden', !esLogin);
            panelRegister.classList.toggle('hidden', esLogin);

            tabLogin.className = 'py-2 text-sm font-medium rounded-md transition ' +
                (esLogin ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900');

            tabRegister.className = 'py-2 text-sm font-medium rounded-md transition ' +
                (!esLogin ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900');
        }
    </script>
@endsection