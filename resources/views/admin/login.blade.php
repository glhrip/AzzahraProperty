@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container">

            <div class="auth-wrapper">
                <div class="auth-card">

                    <h2 class="auth-title">Admin Login</h2>
                    <p class="auth-subtitle">
                        Masuk ke panel admin Azzahra Property
                    </p>

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="auth-error">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{-- SUCCESS --}}
                    @if (session('success'))
                        <div class="auth-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/login') }}">
                        @csrf

                        <div class="form-group">
                            <label>Email Admin</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@email.com"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="********" required>
                        </div>

                        <button type="submit" class="btn-primary btn-block">
                            Masuk Admin
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </section>
@endsection
