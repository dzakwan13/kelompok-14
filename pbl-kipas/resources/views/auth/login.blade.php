<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1565C0">
    <title>Masuk - StayCool</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">

    <main class="auth-shell">
        <aside class="auth-intro">
            <a href="{{ route('login') }}" class="auth-brand" aria-label="StayCool">
                <span class="auth-brand-mark">S</span>
                <span>StayCool</span>
            </a>

            <div class="auth-intro-content">
                <span class="auth-eyebrow">SMART FAN MONITORING</span>
                <h1>Kenyamanan ruangan, dalam kendali Anda.</h1>
                <p>Pantau suhu dan kelola kipas Anda dengan lebih mudah melalui satu platform.</p>

                <div class="auth-feature">
                    <span class="auth-feature-icon">⌁</span>
                    <span>
                        <strong>Monitoring lebih mudah</strong>
                        <small>Pantau kondisi kipas dari dashboard StayCool.</small>
                    </span>
                </div>
                <div class="auth-feature">
                    <span class="auth-feature-icon">◷</span>
                    <span>
                        <strong>Informasi tersimpan</strong>
                        <small>Lihat kembali data dan riwayat kipas Anda.</small>
                    </span>
                </div>
            </div>

            <p class="auth-intro-footer">StayCool · IoT Fan Monitoring</p>
        </aside>

        <section class="auth-form-panel">
            <div class="auth-form-wrap">
                <div class="auth-mobile-brand">
                    <span class="auth-brand-mark">S</span>
                    <span>StayCool</span>
                </div>

                <div class="auth-heading">
                    <span class="auth-eyebrow auth-eyebrow-blue">SELAMAT DATANG KEMBALI</span>
                    <h2>Masuk ke akun Anda</h2>
                    <p>Masukkan email dan password untuk melanjutkan.</p>
                </div>

                @if (session('success'))
                    <div class="auth-alert auth-alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="auth-alert auth-alert-error" role="alert">
                        <strong>Login belum berhasil.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="auth-form">
                    @csrf

                    <div class="auth-field">
                        <label for="email">Alamat email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" class="auth-submit">
                        Masuk ke StayCool
                        <span aria-hidden="true">→</span>
                    </button>
                </form>

                <p class="auth-switch">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </p>

                <p class="auth-legal">Dengan masuk, Anda dapat mengakses dashboard monitoring StayCool.</p>
            </div>
        </section>
    </main>

</body>
</html>
