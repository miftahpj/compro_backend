<!DOCTYPE html>
<html>

<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Login Admin</h3>

        @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
        @endif

        @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <input type="text" name="nama_user" placeholder="Nama Pengguna" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>

</html>