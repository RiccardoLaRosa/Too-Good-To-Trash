<x-layouts.layout>
    <div class="d-flex justify-content-center align-items-center mt-5">
        <div class="col-8">
            <h2>Pagina di Registrazione</h2>
            <p>Inserisci i tuoi dati</p>
            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                {{-- Campo per Username --}}
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="username" name="name" value="{{ old('name') }}">
                    @error('name')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>

                {{-- Campo per Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Indirizzo Email</label>
                    <input type="email" class="form-control  @error('email') is-invalid @enderror" id="email" name="email" placeholder="example@gmail.com">
                    @error('email')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>

                {{-- Campo per Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                    @error('password')
                        <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
                
                {{-- Campo per Conferma Password --}}
                <div class="mb-3">
                    <label for="password_confimation" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation">
                </div>

                {{-- Pulsante Registrati --}}
                <button type="submit" class="btn btn-primary">Registrati</button>
            </form>
        </div>
    </div>
</x-layouts.layout>