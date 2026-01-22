<x-app-layout>
<div class="container">
    <h1 class="mb-4">Felhasználók kezelése</h1>

    {{-- sikerüzenet --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- új felhasználó gomb --}}
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">
        ➕ Új felhasználó
    </a>

    {{-- felhasználó lista --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Név</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Admin</th>
                <th>Létrehozva</th>
                <th style="width: 200px">Műveletek</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone ?? 'Nincs megadva' }}</td>
                <td>
                    @if($user->is_admin)
                        <span class="badge bg-success">Admin</span>
                    @else
                        <span class="badge bg-secondary">Felhasználó</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm">
                            ✏️ Szerkesztés
                        </a>
                        
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                  onsubmit="return confirm('Biztosan törölni szeretnéd ezt a felhasználót?')" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    🗑️ Törlés
                                </button>
                            </form>
                        @else
                            <span class="text-muted small">Saját fiók</span>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">
                    Nincsenek felhasználók az adatbázisban.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{-- lapozás --}}
    @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="d-flex justify-content-center">
            {{ $users->links() }}
        </div>
    @endif
</div>
</x-app-layout>