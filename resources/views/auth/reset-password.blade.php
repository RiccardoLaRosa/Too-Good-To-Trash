<x-layouts.layout>
    <div class="d-flex justify-content-center align-items-center mt-5">
        <div class="col-8">
            <h2>Reimposta la tua password</h2>
            <p>Inserisci la tua nuova password</p>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                {{-- Campo per Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Indirizzo Email</label>
                    <input type="hidden" class="form-control " id="email" name="email" placeholder="example@gmail.com" value="{{ $request->email }}">
                </div>

                <input type="hidden" name="token" value="{{request()->route('token')}}">


                {{-- Campo per Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Nuova Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password">
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Campo per Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Conferma Password</label>
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation"
                        name="password_confirmation">
                    @error('password_confirmation')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pulsante Registrati --}}
                <button type="submit" class="btn btn-primary">Conferma</button>

            </form>
        </div>
    </div>
</x-layouts.layout>