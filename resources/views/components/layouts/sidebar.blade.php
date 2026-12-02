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
                                <i class="fa fa-book fa-fw menu-icon" aria-hidden="true"></i>
                                <span class="nav-text">Religions</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-marital-status'))
                        <li>
                            <a href="{{ route('maritalstatus') }}">
                                <i class="fa fa-heart fa-fw menu-icon" aria-hidden="true"></i>
                                <span class="nav-text">Marital Statuses</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-departments'))
                        <li>
                            <a href="{{ route('department') }}">
                                <i class="fa fa-sitemap fa-fw menu-icon" aria-hidden="true"></i>
                                <span class="nav-text">Departments</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-positions'))
                        <li>
                            <a href="{{ route('position') }}">
                                <i class="fa fa-briefcase fa-fw menu-icon" aria-hidden="true"></i>
                                <span class="nav-text">Positions</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('view-master-rank'))
                        <li>
                            <a href="{{ route('rank-menu') }}">
                                <i class="fa fa-star fa-fw menu-icon" aria-hidden="true"></i>
                                <span class="nav-text">Master Rank</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-strength-types'))
                        <li>
                            <a href="{{ route('strength-types') }}">
                                <i class="fa fa-check-square-o fa-fw menu-icon" aria-hidden="true"></i>
                                <span class="nav-text">Master Jenis Kekuatan</span>
                            </a>
                        </li>
                        @endif

                        @if($hasPerm('manage-campaign'))
                        <li>
                            <a href="{{ route('qr-campaign') }}">
                                <i class="fa fa-qrcode fa-fw menu-icon" aria-hidden="true"></i>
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
                            <i class="fa fa-users fa-fw menu-icon" aria-hidden="true"></i>
                            <span class="nav-text">Users</span>
                        </a>
                    </li>
                    @endif
                    @if($hasPerm('manage-role-permission'))
                    <li>
                        <a href="{{ route('roles-permissions') }}">
                            <i class="fa fa-shield fa-fw menu-icon" aria-hidden="true"></i>
                            <span class="nav-text">Roles &amp; Permissions</span>
                        </a>
                    </li>
                    @endif
                    @if($hasPerm('manage-role-menu'))
                    <li>
                        <a href="{{ route('role-menu') }}">
                            <i class="fa fa-list-alt fa-fw menu-icon" aria-hidden="true"></i>
                            <span class="nav-text">Role Menu</span>
                        </a>
                    </li>
                    @endif
                    @endif

                    @if($hasPerm('manage-personel'))
                    <li class="nav-label">Personel</li>
                    <li>
                        <a href="{{ route('personel') }}">
                            <i class="fa fa-id-card-o fa-fw menu-icon" aria-hidden="true"></i>
                            <span class="nav-text">Nominatif</span>
                        </a>
                    </li>
                    @endif

                    @if($hasPerm('manage-activation'))
                    <li class="nav-label">Activation</li>
                    <li>
                        <a href="{{ route('personelactivation') }}">
                            <i class="fa fa-user-plus fa-fw menu-icon" aria-hidden="true"></i>
                            <span class="nav-text">Activation</span>
                        </a>
                    </li>
                    @endif

                    @if($hasPerm('view-report-nominatif-nik|view-report-nominatif-custom|view-report-nominatif|view-report-keluarga|view-report-nomnyata'))
                    <li class="nav-label">Report</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-file-text-o fa-fw menu-icon" aria-hidden="true"></i><span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            @if($hasPerm('view-report-nominatif-nik'))
                            <li>
                                <a href="{{ route('nominatifnik') }}"><i class="fa fa-id-card-o fa-fw menu-icon" aria-hidden="true"></i> Nominatif NIK</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-nominatif-custom'))
                            <li>
                                <a href="{{ route('nominatifcustom') }}"><i class="fa fa-sliders fa-fw menu-icon" aria-hidden="true"></i> Nominatif Custom</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-nominatif'))
                            <li>
                                <a href="{{ route('nominatif') }}"><i class="fa fa-file-text-o fa-fw menu-icon" aria-hidden="true"></i> Nominatif Rutin</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-keluarga'))
                            <li>
                                <a href="{{ route('nomkel') }}"><i class="fa fa-users fa-fw menu-icon" aria-hidden="true"></i> Nominatif Keluarga</a>
                            </li>
                            @endif
                            @if($hasPerm('view-report-nomnyata'))
                            <li>
                                <a href="{{ route('nomnyata') }}"><i class="fa fa-user-circle-o fa-fw menu-icon" aria-hidden="true"></i> Nominatif Nyata Personel</a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if($hasPerm('view-monthly-110|view-monthly-112|view-monthly-210|view-monthly-212|view-monthly-rekap|view-monthly-rekap-pangkat-matra'))
                     <li class="nav-label">Monthly Report</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-calendar fa-fw menu-icon" aria-hidden="true"></i><span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            @if($hasPerm('view-monthly-110'))
                            <li><a href="{{ route('monthly110') }}"><i class="fa fa-file-text-o fa-fw menu-icon" aria-hidden="true"></i> Report 110.1</a></li>
                            @endif
                            @if($hasPerm('view-monthly-112'))
                            <li><a href="{{ route('monthly112') }}"><i class="fa fa-file-text-o fa-fw menu-icon" aria-hidden="true"></i> Report 112.1</a></li>
                            @endif
                            @if($hasPerm('view-monthly-210'))
                            <li><a href="{{ route('monthly210') }}"><i class="fa fa-file-text-o fa-fw menu-icon" aria-hidden="true"></i> Report 210 PNS</a></li>
                            @endif
                            @if($hasPerm('view-monthly-212'))
                            <li><a href="{{ route('monthly212') }}"><i class="fa fa-file-text-o fa-fw menu-icon" aria-hidden="true"></i> Report 212</a></li>
                            @endif
                            @if($hasPerm('view-monthly-rekap'))
                            <li><a href="{{ route('monthlyrekap') }}"><i class="fa fa-table fa-fw menu-icon" aria-hidden="true"></i> Report Rekap</a></li>
                            @endif
                            @if($hasPerm('view-monthly-rekap-pangkat-matra'))
                            <li><a href="{{ route('rekappangkatmatra') }}"><i class="fa fa-star fa-fw menu-icon" aria-hidden="true"></i> Rekap Pangkat Matra</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if($hasPerm('view-rekap-rutin-pmpp|view-rekap-rutin-pmpp-pangkat|view-rekap-personel-per-satker|view-rekap-personel-per-satker-pangkat|view-rekap-personel-per-matra|view-rekap-personel-per-matra-pangkat'))
                    <li class="nav-label">Rekapitulasi</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-bar-chart fa-fw menu-icon" aria-hidden="true"></i><span class="nav-text">Rekap</span>
                        </a>
                        <ul aria-expanded="false">
                            @if($hasPerm('view-rekap-rutin-pmpp'))
                            <li><a href="{{ route('rekap-rutin-pmpp') }}"><i class="fa fa-list-alt fa-fw menu-icon" aria-hidden="true"></i> Rekap Rutin PMPP</a></li>
                            @endif
                            @if($hasPerm('view-rekap-rutin-pmpp-pangkat'))
                            <li><a href="{{ route('rekap-rutin-pmpp-pangkat') }}"><i class="fa fa-star fa-fw menu-icon" aria-hidden="true"></i> Rekap Rutin PMPP (Pangkat)</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-satker'))
                            <li><a href="{{ route('rekap-personel-per-satker') }}"><i class="fa fa-sitemap fa-fw menu-icon" aria-hidden="true"></i> Rekap Personel per Satker</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-satker-pangkat'))
                            <li><a href="{{ route('rekap-personel-per-satker-pangkat') }}"><i class="fa fa-sitemap fa-fw menu-icon" aria-hidden="true"></i> Rekap Personel per Satker (Pangkat)</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-matra'))
                            <li><a href="{{ route('rekap-personel-per-matra') }}"><i class="fa fa-pie-chart fa-fw menu-icon" aria-hidden="true"></i> Rekap Personel per Matra</a></li>
                            @endif
                            @if($hasPerm('view-rekap-personel-per-matra-pangkat'))
                            <li><a href="{{ route('rekap-personel-per-matra-pangkat') }}"><i class="fa fa-pie-chart fa-fw menu-icon" aria-hidden="true"></i> Rekap Personel per Matra (Pangkat)</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    <li class="nav-label">Logout</li>
                    <li>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa fa-sign-out fa-fw menu-icon" aria-hidden="true"></i>
                            <span class="nav-text">Logout</span>
                        </a>
                        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                            @csrf
                        </form>
                    </li>

                    
                    
                </ul>
            </div>
        </div>