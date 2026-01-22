<x-app-layout>
<div class="container">
    <h1 class="mb-4">Felhasználó szerkesztése</h1>

    {{-- validációs hibák --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- szerkesztő űrlap --}}
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Teljes név</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Email cím</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Új jelszó (opcionális)</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Hagyd üresen, ha nem szeretnéd megváltoztatni"
            >
            <small class="form-text text-muted">
                Csak akkor töltsd ki, ha új jelszót szeretnél beállítani.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Új jelszó megerősítése</label>
            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Hagyd üresen, ha nem változtatsz jelszót"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Telefonszám</label>
            <input
                type="tel"
                name="phone"
                class="form-control"
                value="{{ old('phone', $user->phone) }}"
                placeholder="Pl. +36 30 123 4567"
            >
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input 
                    type="checkbox" 
                    class="form-check-input" 
                    id="is_admin" 
                    name="is_admin" 
                    value="1"
                    {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                    @if($user->id === auth()->id()) disabled @endif
                >
                <label class="form-check-label" for="is_admin">
                    Admin jogosultság
                </label>
            </div>
            @if($user->id === auth()->id())
                <small class="form-text text-muted text-warning">
                    Saját admin jogosultságodat nem módosíthatod.
                </small>
                <input type="hidden" name="is_admin" value="{{ $user->is_admin ? '1' : '0' }}">
            @else
                <small class="form-text text-muted">
                    Az admin felhasználók kezelhetik az eseményeket és más felhasználókat.
                </small>
            @endif
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">
                💾 Mentés
            </button>

            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                ↩️ Vissza
            </a>

            @if($user->id !== auth()->id())
                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-info">
                    👁️ Részletek
                </a>
            @endif
        </div>
    </form>

    @if($user->id !== auth()->id())
        <hr class="my-4">
        
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Veszélyes művelet</h5>
            </div>
            <div class="card-body">
                <p class="card-text">
                    A felhasználó törlése visszafordíthatatlan művelet. Minden kapcsolódó adat elvész.
                </p>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                      onsubmit="return confirm('Biztosan törölni szeretnéd ezt a felhasználót? Ez a művelet visszafordíthatatlan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        🗑️ Felhasználó törlése
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
</x-app-layout>