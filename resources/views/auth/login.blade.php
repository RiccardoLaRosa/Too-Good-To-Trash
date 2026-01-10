<x-layouts.layout>
    <div class="d-flex justify-content-center align-items-center mt-5 mb-5 px-0">
        <div class="col-6">
            <h2 class="mb-3 text-center">Benvenuto {{-- {{auth()->user()->name}} --}}</h2>
            <p class="mb-4 text-center mt-1 fs-4"> Non hai ancora un account? <a href="{{ route('register') }}">Crealo qui!</a></p>
            <form action="{{ route('login.store') }}" method="POST" class="mx-auto p-5 border rounded shadow">
                @csrf

                {{-- Campo per Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Indirizzo Email</label>
                    <input type="email" class="form-control  @error('email') is-invalid @enderror" id="email"
                        name="email" placeholder="example@gmail.com">
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Campo per Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password">
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    {{-- Checkbox per Ricordami --}}
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ricordami</label>
                </div>

                {{-- Pulsante Registrati --}}
                <button type="submit" class="btn btn-primary">Accedi</button>

                {{-- Link per password dimenticata --}}
                <a href="{{ route('password.request') }}" class="ms-2 text-decoration-none text-black">Password
                    Dimenticata?</a>

            </form>
        </div>
    </div>
</x-layouts.layout>
