@extends('layouts.app')

@section('title', 'Masuk - ' . ($konfig->app_name ?? 'SiMAG'))

@section('content')
@php
    $konfig = \App\Models\Konfigurasi::first();
    $appName = $konfig->app_name ?? 'SiMAG';
    $tagline = $konfig->app_tagline ?? 'Sistem Manajemen Administrasi Guru';
    $quote = $konfig->login_quote ?? 'Digitalisasi administrasi sekolah untuk mendukung Kurikulum Merdeka secara terpadu.';
    $quoteAuthor = $konfig->login_quote_author ?? 'SMP Negeri — Terintegrasi & Profesional';
@endphp
<div class="container-fluid px-0 min-vh-100 d-flex" style="background: linear-gradient(135deg, #001a6e 0%, #00288e 40%, #0035b0 70%, #0040d0 100%); position: relative; overflow: hidden;">
    <div style="position: absolute; top: -50%; left: -20%; width: 80%; height: 150%; background: radial-gradient(ellipse, rgba(255,255,255,0.03) 0%, transparent 70%); pointer-events: none;"></div>
    <div style="position: absolute; bottom: -30%; right: -10%; width: 60%; height: 100%; background: radial-gradient(ellipse, rgba(107,216,203,0.04) 0%, transparent 70%); pointer-events: none;"></div>

    <div class="row g-0 w-100 align-items-center">
        <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-center px-5" style="position: relative;">
            <div style="max-width: 520px; margin-left: auto; margin-right: auto;">
                <div style="color: #ffffff; margin-bottom: 2rem;">
                    <div style="font-size: 2.5rem; font-weight: 700; letter-spacing: -0.02em; line-height: 1.2;">
                        {{ $appName }}
                    </div>
                    <div style="font-size: 0.95rem; color: rgba(255,255,255,0.6); margin-top: 0.5rem; letter-spacing: 0.02em;">
                        {{ $tagline }}
                    </div>
                </div>

                <div style="border-left: 3px solid #6bd8cb; padding-left: 1.5rem;">
                    <div style="color: rgba(255,255,255,0.85); font-size: 1.1rem; font-weight: 500; line-height: 1.6;">
                        "{{ $quote }}"
                    </div>
                    <div style="color: rgba(255,255,255,0.4); font-size: 0.85rem; margin-top: 0.75rem;">
                        {{ $quoteAuthor }}
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-5 d-flex justify-content-center py-5 px-4">
            <div style="width: 100%; max-width: 400px; background: #ffffff; border-radius: 1rem; padding: 2.5rem; box-shadow: 0 8px 32px rgba(0,0,0,0.12);">
                <div class="text-center mb-4 d-lg-none">
                    <div style="font-size: 1.5rem; font-weight: 700; color: #00288e;">{{ $appName }}</div>
                    <div style="font-size: 0.8rem; color: #757684;">{{ $tagline }}</div>
                </div>

                <h5 style="color: #1a1b22; font-weight: 600; margin-bottom: 0.25rem;">Selamat Datang</h5>
                <p style="color: #757684; font-size: 0.85rem; margin-bottom: 1.75rem;">Silakan masuk ke akun Anda</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" style="color: #444653; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.4rem; display: block;">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            style="width: 100%; padding: 0.7rem 1rem; background: #fbf8ff; border: 1px solid #c4c5d5; border-radius: 0.5rem; color: #1a1b22; font-size: 0.9rem; outline: none; transition: all 0.2s;"
                            onfocus="this.style.borderColor='#00288e'; this.style.boxShadow='0 0 0 3px rgba(0,40,142,0.1)'"
                            onblur="this.style.borderColor='#c4c5d5'; this.style.boxShadow='none'">
                        @error('email')
                            <div style="color: #ba1a1a; font-size: 0.75rem; margin-top: 0.3rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" style="color: #444653; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.4rem; display: block;">Kata Sandi</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            style="width: 100%; padding: 0.7rem 1rem; background: #fbf8ff; border: 1px solid #c4c5d5; border-radius: 0.5rem; color: #1a1b22; font-size: 0.9rem; outline: none; transition: all 0.2s;"
                            onfocus="this.style.borderColor='#00288e'; this.style.boxShadow='0 0 0 3px rgba(0,40,142,0.1)'"
                            onblur="this.style.borderColor='#c4c5d5'; this.style.boxShadow='none'">
                        @error('password')
                            <div style="color: #ba1a1a; font-size: 0.75rem; margin-top: 0.3rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <label style="color: #757684; font-size: 0.8rem; display: flex; align-items: center; gap: 0.4rem; cursor: pointer;">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}
                                style="accent-color: #006a61;">
                            Ingat Saya
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" style="color: #757684; font-size: 0.8rem; text-decoration: none; transition: color 0.2s;"
                               onmouseover="this.style.color='#00288e'" onmouseout="this.style.color='#757684'">
                                Lupa Kata Sandi?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                        style="width: 100%; padding: 0.75rem; background: #006a61; border: none; border-radius: 0.5rem; color: #ffffff; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.background='#008075'; this.style.transform='translateY(-1px)'"
                        onmouseout="this.style.background='#006a61'; this.style.transform='none'"
                        onmousedown="this.style.transform='translateY(0)'">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                    </button>

                    @if (Route::has('register'))
                        <div class="text-center mt-4">
                            <span style="color: #757684; font-size: 0.8rem;">Belum punya akun? </span>
                            <a href="{{ route('register') }}" style="color: #444653; font-size: 0.8rem; text-decoration: none; font-weight: 500; transition: color 0.2s;"
                               onmouseover="this.style.color='#00288e'" onmouseout="this.style.color='#444653'">
                                Daftar
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <footer style="position: absolute; bottom: 1rem; left: 0; right: 0; text-align: center; color: rgba(255,255,255,0.2); font-size: 0.7rem;">
        &copy; {{ date('Y') }} Asep Cahya Nugraha, ST
    </footer>
</div>
@endsection
