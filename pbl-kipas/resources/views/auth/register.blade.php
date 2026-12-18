<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1565C0">
    <title>Daftar - StayCool</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">

    <main class="auth-shell auth-shell-register">
        <aside class="auth-intro">
            <a href="{{ route('login') }}" class="auth-brand" aria-label="StayCool">
                <span class="auth-brand-mark">S</span>
                <span>StayCool</span>
            </a>

            <div class="auth-intro-content">
                <span class="auth-eyebrow">MULAI DENGAN STAYCOOL</span>
                <h1>Kelola kipas dengan cara yang lebih praktis.</h1>
                <p>Buat akun untuk mulai menggunakan sistem monitoring kipas berbasis IoT.</p>

                <div class="auth-feature">
                    <span class="auth-feature-icon">⌁</span>
                    <span>
                        <strong>Satu dashboard</strong>
                        <small>Akses informasi perangkat kipas Anda.</small>
                    </span>
                </div>
                <div class="auth-feature">
                    <span class="auth-feature-icon">◷</span>
                    <span>
                        <strong>Riwayat pemantauan</strong>
                        <small>Informasi suhu dan kondisi kipas tersimpan.</small>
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
                    <span class="auth-eyebrow auth-eyebrow-blue">BUAT AKUN BARU</span>
                    <h2>Daftar ke StayCool</h2>
                    <p>Lengkapi informasi berikut untuk membuat akun.</p>
                </div>

                @if (session('success'))
                    <div class="auth-alert auth-alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="auth-alert auth-alert-error" role="alert">
                        <strong>Periksa kembali data Anda.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" class="auth-form">
                    @csrf

                    <div class="auth-field">
                        <label for="name">Nama lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="email">Alamat email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                        <small class="auth-field-hint">Gunakan minimal 8 karakter.</small>
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">Konfirmasi password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                    </div>

                    <button type="submit" class="auth-submit">
                        Buat akun
                        <span aria-hidden="true">→</span>
                    </button>
                </form>

                <p class="auth-switch">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </p>

                <p class="auth-legal">Dengan mendaftar, Anda dapat mulai menggunakan layanan StayCool.</p>
            </div>
        </section>
    </main>

</body>
</html>
