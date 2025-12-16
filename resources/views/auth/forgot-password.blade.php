<x-layouts.layout>
    <div class="d-flex justify-content-center align-items-center mt-5">
        <div class="col-8">
            <h2>Recupera la tua Password</h2>

            <form action="{{ route('password.email') }}" method="POST">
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

                {{-- Pulsante Registrati --}}
                <button type="submit" class="btn btn-primary">Invia Mail</button>

            </form>
        </div>
    </div>
</x-layouts.layout>





