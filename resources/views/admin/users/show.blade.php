<x-app-layout>
<div class="container">
    <h1 class="mb-4">Felhasználó részletei</h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Alapadatok</h5>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">ID:</dt>
                        <dd class="col-sm-9">{{ $user->id }}</dd>

                        <dt class="col-sm-3">Név:</dt>
                        <dd class="col-sm-9">{{ $user->name }}</dd>

                        <dt class="col-sm-3">Email:</dt>
                        <dd class="col-sm-9">{{ $user->email }}</dd>

                        <dt class="col-sm-3">Telefon:</dt>
                        <dd class="col-sm-9">{{ $user->phone ?? 'Nincs megadva' }}</dd>

                        <dt class="col-sm-3">Jogosultság:</dt>
                        <dd class="col-sm-9">
                            @if($user->is_admin)
                                <span class="badge bg-success">Admin</span>
                            @else
                                <span class="badge bg-secondary">Felhasználó</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Létrehozva:</dt>
                        <dd class="col-sm-9">{{ $user->created_at->format('Y-m-d H:i:s') }}</dd>

                        <dt class="col-sm-3">Utolsó módosítás:</dt>
                        <dd class="col-sm-9">{{ $user->updated_at->format('Y-m-d H:i:s') }}</dd>

                        @if($user->email_verified_at)
                            <dt class="col-sm-3">Email megerősítve:</dt>
                            <dd class="col-sm-9">
                                <span class="badge bg-success">
                                    {{ $user->email_verified_at->format('Y-m-d H:i:s') }}
                                </span>
                            </dd>
                        @else
                            <dt class="col-sm-3">Email státusz:</dt>
                            <dd class="col-sm-9">
                                <span class="badge bg-warning">Nincs megerősítve</span>
                            </dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Műveletek</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                            ✏️ Szerkesztés
                        </a>

                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            ↩️ Vissza a listához
                        </a>

                        @if($user->id !== auth()->id())
                            <hr>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                  onsubmit="return confirm('Biztosan törölni szeretnéd ezt a felhasználót?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    🗑️ Felhasználó törlése
                                </button>
                            </form>
                        @else
                            <div class="alert alert-info mb-0">
                                <small>Ez a saját fiókod, ezért nem törölheted.</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Regisztrációk száma --}}
            @if(isset($user->registrations_count))
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">Statisztikák</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-1">
                            <strong>Regisztrációk száma:</strong> {{ $user->registrations_count ?? 0 }}
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Felhasználó regisztrációi --}}
    @if(isset($user->registrations) && $user->registrations->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Esemény regisztrációk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Esemény</th>
                                <th>Dátum</th>
                                <th>Helyszín</th>
                                <th>Regisztráció dátuma</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->registrations as $registration)
                                <tr>
                                    <td>{{ $registration->event->title }}</td>
                                    <td>{{ $registration->event->date->format('Y-m-d H:i') }}</td>
                                    <td>{{ $registration->event->location }}</td>
                                    <td>{{ $registration->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
</x-app-layout>