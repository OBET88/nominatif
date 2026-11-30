        <div class="header">
            <div class="header-content clearfix">

                <div class="nav-control">
                    <div class="hamburger">
                        <span class="toggle-icon"><i class="icon-menu"></i></span>
                    </div>
                </div>

                <div class="header-left">
                    <div class="input-group icons">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-transparent border-0 pr-2 pr-sm-3" id="basic-addon1"><i class="mdi mdi-magnify"></i></span>
                        </div>
                        <input type="search" class="form-control" placeholder="Cari personel..." aria-label="Search">
                    </div>
                </div>

                <div class="header-right">
                    <ul class="clearfix">
                        {{-- Pesan: registrasi baru yang belum diverifikasi (1 notifikasi per NRP) --}}
                        <li class="icons dropdown"><a href="javascript:void(0)" data-toggle="dropdown">
                                <i class="mdi mdi-email-outline"></i>
                                @php
                                    $latestLogIds = \App\Models\RegistrationLog::whereNull('verified_at')
                                        ->where('status', 'submitted')
                                        ->whereNotNull('nrp')
                                        ->selectRaw('MAX(id) as id')
                                        ->groupBy('nrp')
                                        ->pluck('id');
                                    $unreadCount = $latestLogIds->count();
                                    $unreadLogs = $latestLogIds->isEmpty()
                                        ? collect()
                                        : \App\Models\RegistrationLog::with('campaign')
                                            ->whereIn('id', $latestLogIds)
                                            ->latest('id')
                                            ->limit(5)
                                            ->get();
                                @endphp
                                @if($unreadCount > 0)
                                    <span class="badge gradient-1 badge-pill badge-primary">{{ $unreadCount }}</span>
                                @endif
                            </a>
                            <div class="drop-down animated fadeIn dropdown-menu">
                                <div class="dropdown-content-heading d-flex justify-content-between">
                                    <span>{{ $unreadCount }} Registrasi Belum Diverifikasi</span>
                                </div>
                                <div class="dropdown-content-body">
                                    <ul>
                                        @forelse($unreadLogs as $log)
                                            <li class="notification-unread">
                                                <a href="{{ route('registration-log.verify', $log->id) }}">
                                                    <img src="/assets/images/user/1.png" class="avatar-icon bg-info-lighten-2" height="32" width="32" alt="{{ $log->nrp ?: 'User' }}">
                                                    <div class="notification-content">
                                                        <div class="notification-heading">{{ $log->nrp ?: 'Registrasi Baru' }}</div>
                                                        <div class="notification-timestamp">{{ $log->submitted_at?->diffForHumans() }}</div>
                                                        <div class="notification-text">
                                                            @if($log->action === 'create') Registrasi baru
                                                            @elseif($log->action === 'update') Update data
                                                            @else Pendaftaran
                                                            @endif
                                                            — {{ $log->campaign?->name ?? 'Campaign' }}
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                        @empty
                                            <li>
                                                <div class="p-3 text-center text-muted small">
                                                    <i class="fa fa-check-circle text-success mb-1 d-block" style="font-size:1.2rem"></i>
                                                    Semua registrasi sudah diverifikasi
                                                </div>
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </li>

                        {{-- Notifikasi: campaign expired atau hampir berakhir --}}
                        <li class="icons dropdown"><a href="javascript:void(0)" data-toggle="dropdown">
                                <i class="mdi mdi-bell-outline"></i>
                                @php
                                    $expiringCount = \App\Models\QrCampaign::where('status', 'active')
                                        ->where('ends_at', '>', now())
                                        ->where('ends_at', '<=', now()->addDays(7))
                                        ->count();
                                @endphp
                                @if($expiringCount > 0)
                                    <span class="badge badge-pill gradient-2 badge-primary">{{ $expiringCount }}</span>
                                @endif
                            </a>
                            <div class="drop-down animated fadeIn dropdown-menu dropdown-notfication">
                                <div class="dropdown-content-heading d-flex justify-content-between">
                                    <span>{{ $expiringCount ? $expiringCount . ' Kampanye Segera Berakhir' : 'Tidak ada notifikasi' }}</span>
                                </div>
                                <div class="dropdown-content-body">
                                    <ul>
                                        @forelse(\App\Models\QrCampaign::where('status', 'active')->where('ends_at', '>', now())->where('ends_at', '<=', now()->addDays(7))->get() as $c)
                                            <li>
                                                <a href="{{ url('/dashboard') }}#qr-campaign">
                                                    <span class="mr-3 avatar-icon bg-warning-lighten-2"><i class="icon-notification"></i></span>
                                                    <div class="notification-content">
                                                        <h6 class="notification-heading">{{ $c->name }}</h6>
                                                        <span class="notification-text">Berakhir: {{ $c->ends_at?->diffForHumans() }}</span>
                                                    </div>
                                                </a>
                                            </li>
                                        @empty
                                            <li>
                                                <div class="p-3 text-center text-muted small">Tidak ada notifikasi</div>
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </li>

                        {{-- Profil user --}}
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                                <span class="activity active"></span>
                                <img src="/assets/images/user/1.png" height="40" width="40" alt="{{ auth()->user()->name }}">
                            </div>
                            <div class="drop-down dropdown-profile dropdown-menu">
                                <div class="dropdown-content-heading d-flex align-items-center px-3 py-2">
                                    <div>
                                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                        <div class="text-muted small">{{ auth()->user()->email }}</div>
                                    </div>
                                </div>
                                <div class="dropdown-content-body">
                                    <ul>
                                        <li class="px-3 py-1">
                                            <span class="text-muted small"><i class="fa fa-user-o mr-1"></i>{{ auth()->user()->name }}</span>
                                        </li>
                                        <li class="px-3 py-1">
                                            <span class="text-muted small"><i class="fa fa-envelope-o mr-1"></i>{{ auth()->user()->email }}</span>
                                        </li>
                                        <hr class="my-2">
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item bg-transparent border-0 p-0 text-danger w-100 text-left">
                                                    <i class="fa fa-sign-out mr-1"></i> Keluar
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
