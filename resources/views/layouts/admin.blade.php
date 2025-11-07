<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f8ff;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #0b5ed7);
            color: white;
            padding-top: 1rem;
            border-right: 3px solid #0a58ca;
        }

        .sidebar h4 {
            font-weight: 600;
        }

        .sidebar a {
            color: #e9ecef;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 10px;
            margin: 4px 10px;
            transition: all 0.2s;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: white;
            color: #0d6efd;
        }

        .sidebar .btn-danger {
            background-color: #dc3545;
            border: none;
            font-weight: 500;
        }

        .sidebar .btn-danger:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar --}}
            <div class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-center mb-4">Admin</h4>

                @php
                use App\Models\ComproUser;
                use Illuminate\Support\Str;
                use Illuminate\Support\Facades\Route;

                $user = session('user');
                $userData = $user ? ComproUser::with(['roles.permissions.modul'])->find($user->id_user) : null;
                $modules = $userData ? $userData->modules() : collect([]);
                $currentUrl = request()->url();

                // Mapping nama modul ke route khusus
                $customRoutes = [
                'role' => 'admin.roles',
                'roles' => 'admin.roles',
                'permission' => 'admin.permissions',
                'permissions' => 'admin.permissions',
                'user permission' => 'admin.permissions',
                'user permissions' => 'admin.permissions',
                'user' => 'admin.users',
                'users' => 'admin.users',
                'module' => 'admin.modules',
                'modules' => 'admin.modules',
                'dashboard' => 'admin.dashboard',
                ];
                @endphp

                <p class="text-center text-light small mb-4">
                    {{ $user->nama_user ?? 'Guest' }}
                </p>

                {{-- Menu dinamis --}}
                @if ($modules->isNotEmpty())
                @foreach ($modules as $modul)
                @php
                $namaModul = strtolower(trim($modul->nama_modul));
                $slugModul = Str::slug($namaModul, '-');
                $active = str_contains($currentUrl, $slugModul) ? 'active' : '';

                // Tentukan URL modul
                if (array_key_exists($namaModul, $customRoutes) && Route::has($customRoutes[$namaModul])) {
                $url = route($customRoutes[$namaModul]);
                } elseif (Route::has('admin.' . $slugModul)) {
                $url = route('admin.' . $slugModul);
                } else {
                // Fallback ke /admin/{modul}
                $url = url('admin/' . $slugModul);
                }
                @endphp

                <a href="{{ $url }}" class="{{ $active }}">
                    📦 {{ ucfirst($modul->nama_modul) }}
                </a>
                @endforeach
                @else
                <p class="text-center text-light small">Tidak ada modul diakses</p>
                @endif

                {{-- Logout --}}
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-4 text-center">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger w-75">Logout</button>
                </form>
            </div>

            {{-- Konten utama --}}
            <div class="col-md-9 col-lg-10 py-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>