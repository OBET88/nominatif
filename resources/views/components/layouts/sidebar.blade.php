        @php
            $currentUser = auth()->user();
            $isAdmin = $currentUser && ($currentUser->role === 'admin' || $currentUser->hasRole('admin'));
        @endphp
        <div class="nk-sidebar">
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                      <li class="nav-label">Menu</li>
                     <li>
                            <a href="{{ route('religions') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Religions</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('maritalstatus') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Marital Statuses</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('department') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Departments</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('position') }}">
                                <i class="icon-badge menu-icon"></i>
                                <span class="nav-text">Positions</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('qr-campaign') }}">
                                <i class="fa fa-qrcode menu-icon"></i>
                                <span class="nav-text">QR Registrasi</span>
                            </a>
                        </li>

                    @if($isAdmin)
                    <li class="nav-label">Admin</li>
                    <li>
                        <a href="{{ route('users') }}">
                            <i class="fa fa-users menu-icon"></i>
                            <span class="nav-text">Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('roles-permissions') }}">
                            <i class="fa fa-shield menu-icon"></i>
                            <span class="nav-text">Roles &amp; Permissions</span>
                        </a>
                    </li>
                    @endif

                    <li class="nav-label">Personel</li>
                    <li>
                        <a href="{{ route('personel') }}">
                            <i class="icon-badge menu-icon"></i>
                            <span class="nav-text">Nominatif</span>
                        </a>
                    </li>

                    <li class="nav-label">Activation</li>
                    <li>
                        <a href="{{ route('personelactivation') }}">
                            <i class="icon-badge menu-icon"></i>
                            <span class="nav-text">Activation</span>
                        </a>
                    </li>

                    {{-- <li class="nav-label">Report</li>
                    <li>
                        <a href="/printnominatif" aria-expanded="false">
                            <i class="icon-badge menu-icon"></i><span class="nav-text">Print Nominatif</span>
                        </a>
                    </li> --}}

                    <li class="nav-label">Report</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-speedometer menu-icon"></i><span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            
                            <li>
                                <a href="{{ route('nominatifnik') }}">Nominatif NIK</a>
                            </li>
                            <li>
                                <a href="{{ route('nominatifcustom') }}">Nominatif Custom</a>
                            </li>
                            <li>
                                <a href="{{ route('nominatif') }}">Nominatif Rutin</a>
                            </li>
                            <li>
                                <a href="{{ route('nomkel') }}">Nominatif Keluarga</a>
                            </li>
                            <li>
                                <a href="{{ route('nomnyata') }}">Nominatif Nyata Personel</a>
                            </li>

                            {{-- <li><a href="/printnominatif">Nominatif Rutin</a></li> --}}
                            
                        </ul>
                    </li>
                     <li class="nav-label">Monthly Report</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-speedometer menu-icon"></i><span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            
                            <li><a href="{{ route('monthly110') }}">Report 110.1</a></li>
                            <li><a href="{{ route('monthly112') }}">Report 112.1</a></li>
                            <li><a href="{{ route('monthly210') }}">Report 210 PNS</a></li>
                            <li><a href="{{ route('monthly212') }}">Report 212</a></li>
                            <li><a href="{{ route('monthlyrekap') }}">Report Rekap</a></li>
                            <li><a href="{{ route('rekappangkatmatra') }}">Rekap Pangkat Matra</a></li>

                            
                            
                        </ul>
                    </li>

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