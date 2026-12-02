        @php
            $currentUser = auth()->user();
            $isAdmin = $currentUser && ($currentUser->role === 'admin' || $currentUser->hasRole('admin'));
            $hasPerm = fn (string $perm) => $currentUser && $currentUser->hasPermission($perm);
        @endphp
        <div class="nk-sidebar">
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                    @if($hasPerm('manage-religions|manage-marital-status|manage-departments|manage-positions|view-master-rank|manage-strength-types|manage-campaign'))
                        <li class="nav-label">Menu</li>
                        @if($hasPerm('manage-religions'))
                        <li>
                            <a href="{{ route('religions') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Religions</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-marital-status'))
                        <li>
                            <a href="{{ route('maritalstatus') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Marital Statuses</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-departments'))
                        <li>
                            <a href="{{ route('department') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Departments</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-positions'))
                        <li>
                            <a href="{{ route('position') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Positions</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('view-master-rank'))
                        <li>
                            <a href="{{ route('rank-menu') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Master Rank</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-strength-types'))
                        <li>
                            <a href="{{ route('strength-types') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Master Jenis Kekuatan</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-campaign'))
                        <li>
                            <a href="{{ route('qr-campaign') }}">
                                <i class="fa fa-qrcode menu-icon"></i>
                                <span class="nav-text">QR Registrasi</span>
                            </a>
                        </li>
                        @endif
                    @endif

                    @if($hasPerm('manage-users|manage-role-permission|manage-role-menu'))
                    <li class="nav-label">Admin</li>
                    @if($hasPerm('manage-users'))
                    <li>
                        <a href="{{ route('users') }}">
                            <i class="fa fa-users menu-icon"></i>
                            <span class="nav-text">Users</span>
                        </a>
                    </li>
                    @endif
                    @if($hasPerm('manage-role-permission'))
                    <li>
                        <a href="{{ route('roles-permissions') }}">
                            <i class="fa fa-shield menu-icon"></i>
                            <span class="nav-text">Roles &amp; Permissions</span>
                        </a>
                    </li>
                    @endif
                    @if($hasPerm('manage-role-menu'))
                    <li>
                        <a href="{{ route('role-menu') }}">
                            <i class="fa fa-list menu-icon"></i>
                            <span class="nav-text">Role Menu</span>
                        </a>
                    </li>
                    @endif
                    @endif

                    @if($hasPerm('manage-personel'))
                    <li class="nav-label">Personel</li>
                    <li>
                        <a href="{{ route('personel') }}">
                            <i class="icon-badge menu-icon"></i>
                            <span class="nav-text">Nominatif</span>
                        </a>
                    </li>
                    @endif

                    @if($hasPerm('manage-activation'))
                    <li class="nav-label">Activation</li>
                    <li>
                        <a href="{{ route('personelactivation') }}">
                            <i class="icon-badge menu-icon"></i>
                            <span class="nav-text">Activation</span>
                        </a>
                    </li>
                    @endif

                    @if($hasPerm('view-report-nominatif-nik|view-report-nominatif-custom|view-report-nominatif|view-report-keluarga|view-report-nomnyata'))
                    <li class="nav-label">Report</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-speedometer menu-icon"></i><span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            @if($hasPerm('view-report-nominatif-nik'))
                            <li>
                                <a href="{{ route('nominatifnik') }}">Nominatif NIK</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-nominatif-custom'))
                            <li>
                                <a href="{{ route('nominatifcustom') }}">Nominatif Custom</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-nominatif'))
                            <li>
                                <a href="{{ route('nominatif') }}">Nominatif Rutin</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-keluarga'))
                            <li>
                                <a href="{{ route('nomkel') }}">Nominatif Keluarga</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-nomnyata'))
                            <li>
                                <a href="{{ route('nomnyata') }}">Nominatif Nyata Personel</a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if($hasPerm('view-monthly-110|view-monthly-112|view-monthly-210|view-monthly-212|view-monthly-rekap|view-monthly-rekap-pangkat-matra'))
                     <li class="nav-label">Monthly Report</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-speedometer menu-icon"></i><span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            @if($hasPerm('view-monthly-110'))
                            <li><a href="{{ route('monthly110') }}">Report 110.1</a></li>
                            @endif
                            @if($hasPerm('view-monthly-112'))
                            <li><a href="{{ route('monthly112') }}">Report 112.1</a></li>
                            @endif
                            @if($hasPerm('view-monthly-210'))
                            <li><a href="{{ route('monthly210') }}">Report 210 PNS</a></li>
                            @endif
                            @if($hasPerm('view-monthly-212'))
                            <li><a href="{{ route('monthly212') }}">Report 212</a></li>
                            @endif
                            @if($hasPerm('view-monthly-rekap'))
                            <li><a href="{{ route('monthlyrekap') }}">Report Rekap</a></li>
                            @endif
                            @if($hasPerm('view-monthly-rekap-pangkat-matra'))
                            <li><a href="{{ route('rekappangkatmatra') }}">Rekap Pangkat Matra</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if($hasPerm('view-rekap-rutin-pmpp|view-rekap-rutin-pmpp-pangkat|view-rekap-personel-per-satker|view-rekap-personel-per-satker-pangkat|view-rekap-personel-per-matra|view-rekap-personel-per-matra-pangkat'))
                    <li class="nav-label">Rekapitulasi</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-speedometer menu-icon"></i><span class="nav-text">Rekap</span>
                        </a>
                        <ul aria-expanded="false">
                            @if($hasPerm('view-rekap-rutin-pmpp'))
                            <li><a href="{{ route('rekap-rutin-pmpp') }}">Rekap Rutin PMPP</a></li>
                            @endif
                            @if($hasPerm('view-rekap-rutin-pmpp-pangkat'))
                            <li><a href="{{ route('rekap-rutin-pmpp-pangkat') }}">Rekap Rutin PMPP (Pangkat)</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-satker'))
                            <li><a href="{{ route('rekap-personel-per-satker') }}">Rekap Personel per Satker</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-satker-pangkat'))
                            <li><a href="{{ route('rekap-personel-per-satker-pangkat') }}">Rekap Personel per Satker (Pangkat)</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-matra'))
                            <li><a href="{{ route('rekap-personel-per-matra') }}">Rekap Personel per Matra</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-matra-pangkat'))
                            <li><a href="{{ route('rekap-personel-per-matra-pangkat') }}">Rekap Personel per Matra (Pangkat)</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    <li class="nav-label">Logout</li>
                    <li>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa fa-sign-out menu-icon"></i>
                            <span class="nav-text">Logout</span>
                        </a>
                        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                            @csrf
                        </form>
                    </li>

                    
                    
                </ul>
            </div>
        </div>