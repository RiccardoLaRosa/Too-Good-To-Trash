<x-layouts.layout>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">

                            <h2 class="fw-bold mb-3 text-center">Contattaci</h2>
                            <p class="text-muted text-center mb-4">Hai una domanda o un problema? Scrivici</p>

                            <form action="{{ route('contacts.send') }}" method="POST">
                                @csrf
                                <!-- Nome -->
                                <div class="mb-3">
                                    <label class="form-label">Nome</label>
                                    <input type="text" name="name" class="form-control  @error('name') is-invalid @enderror" placeholder="Il tuo nome" value="{{ old('name') }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control  @error('email') is-invalid @enderror" placeholder="nome@email.com" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Messaggio -->
                                <div class="mb-3">
                                    <label class="form-label">Messaggio</label>
                                    <textarea name="messageText" rows="5" class="form-control  @error('messageText') is-invalid @enderror" placeholder="Scrivi qui il tuo messaggio..." {{ old('messageText') }}>{{ old('messageText') }}</textarea>
                                    @error('messageText')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit -->
                                <button type="submit" class="btn btn-primary btn-lg w-100">Invia messaggio</button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

</x-layouts.layout>
