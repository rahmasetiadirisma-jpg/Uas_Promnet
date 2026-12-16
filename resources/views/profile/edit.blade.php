
@extends('layout.user')

@section('title', 'Profil Saya - Rumah Makan Kiara')

@section('content')

<!-- HEADER -->
<section class="section-top">
    <div class="container">
        <div class="col-lg-10 offset-lg-1 text-center">
            <div class="section-top-title">
                <h1>Profil Saya</h1>
                <ul>
                    <li><a href="{{ route('user.beranda') }}">Home</a></li>
                    <li> / Profil</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Pengaturan Akun</h2>
            <p>Kelola informasi pribadi dan keamanan akun kamu.</p>
        </div>

        @if(session('status') === 'profile-updated')
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i>
                Informasi profil berhasil diperbarui.
            </div>
        @endif

        @if(session('status') === 'password-updated')
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i>
                Password berhasil diperbarui.
            </div>
        @endif

        <div class="row justify-content-center">

            <!-- INFORMASI PROFIL -->
            <div class="col-lg-8 mb-4">

                <div class="card border-0 shadow-sm p-4">

                    <div class="mb-4">
                        <h4>
                            <i class="fa fa-user-circle"
                               style="color:#95613f;"></i>
                            Informasi Profil
                        </h4>
                        <p class="text-muted">
                            Perbarui nama dan alamat email akun kamu.
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('profile.update') }}">

                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   required>

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn text-white px-4"
                                style="background:#063525;">
                            <i class="fa fa-save"></i>
                            Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>

            <!-- UBAH PASSWORD -->
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm p-4">

                    <div class="mb-4">
                        <h4>
                            <i class="fa fa-lock"
                               style="color:#95613f;"></i>
                            Keamanan Akun
                        </h4>
                        <p class="text-muted">
                            Ubah password untuk menjaga keamanan akun kamu.
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('password.update') }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Password Saat Ini</label>
                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   autocomplete="current-password"
                                   required>

                            @error('current_password', 'updatePassword')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   autocomplete="new-password"
                                   required>

                            @error('password', 'updatePassword')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password"
                                   required>

                            @error('password_confirmation', 'updatePassword')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn text-white px-4"
                                style="background:#95613f;">
                            <i class="fa fa-key"></i>
                            Ubah Password
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('user.beranda') }}"
               class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </div>

    </div>
</section>

@endsection
