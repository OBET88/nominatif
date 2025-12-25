    <div class="login-form-bg h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-xl-6">
                    <div class="form-input-content">
                        <div class="card login-form mb-0">
                            <div class="card-body pt-5">
                                <a class="text-center" href="index.html"> <h4>{{ $title }}</h4></a>
        Server: <span id="serverTime">{{ $jam }}</span><br>
        Client: <span id="clientTime">-</span>


                                @if ($error)
                                    <div class="alert alert-danger">
                                        {{ $error }}
                                    </div>
                                @endif

                                


                                <form wire:submit.prevent="login" class="mt-5 mb-5 login-input">

                                    <div class="form-group">
                                        <input
                                            type="email"
                                            class="form-control"
                                            placeholder="Email"
                                            wire:model.defer="email"
                                        >
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group position-relative">
                                        <input
                                            type="{{ $showPassword ? 'text' : 'password' }}"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Password"
                                            wire:model.defer="password"
                                        >

                                        <span
                                            wire:click="togglePassword"
                                            style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer;"
                                            title="{{ $showPassword ? 'Sembunyikan' : 'Tampilkan' }}"
                                        >
                                            {{ $showPassword ? '🙈' : '👁️' }}
                                        </span>

                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>


                                   <button
                                        class="btn login-form__btn submit w-100"
                                        type="submit"
                                        wire:loading.attr="disabled"
                                        wire:target="login"
                                    >
                                        <span wire:loading.remove wire:target="login">
                                            Sign In
                                        </span>

                                        <span wire:loading wire:target="login">
                                            <span class="spinner-border spinner-border-sm"></span>
                                            Signing in...
                                        </span>
                                    </button>

                                </form>

                                <p class="mt-5 login-form__footer">Dont have account? <a href="page-register.html" class="text-primary">Sign Up</a> now</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
<script>
    function updateClientTime() {
        document.getElementById('clientTime').innerText =
            new Date().toLocaleString('id-ID');
    }

    // ⬇️ INI LETAK function updateServerTime
    function updateServerTime() {
        fetch("{{ route('server.time') }}")
            .then(res => res.ok ? res.text() : '{{ $jam }}')
            .then(time => {
                document.getElementById('serverTime').innerText = time;
            })
            .catch(() => {
                document.getElementById('serverTime').innerText = '{{ $jam }}';
            });
    }

    updateClientTime();
    setInterval(updateClientTime, 1000);
    setInterval(updateServerTime, 1000);
</script>
@endpush