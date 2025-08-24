<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item {{ Request::routeIs('admin.dashboard') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-flag" style="color: #bbbabf;"></i>
                <span class="menu-title pl-3">Dashboard</span>
            </a>
        </li>
        <li class="nav-item {{ Request::routeIs('admin.userList') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.userList') }}">
                <i class="fa-solid fa-users"></i>
                <span class="ml-2 menu-title">All Users</span>
            </a>
        </li>
        {{-- <li class="nav-item {{ Request::routeIs('admin.notifications') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.notifications') }}">
                <i class="fa-solid fa-paper-plane"></i>
                <span class="ml-2 menu-title">Send Notifications</span>
            </a> 
        </li> --}}
        @php
            $v2ray_status = \App\Models\AppSetting::where('key', 'v2ray_status')->value('value');
        @endphp
        @if($v2ray_status == 1)
        <li class="nav-item {{ Request::routeIs('admin.v2ray.list') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.v2ray.list') }}">
                <i class="fa-solid fa-server"></i>
                <span class="ml-2 menu-title">V2ray Servers</span>
            </a> 
        </li>
        @endif
        @php
            $openvpn_status = \App\Models\AppSetting::where('key', 'openvpn_status')->value('value');
        @endphp
        @if($openvpn_status == 1)
        <li class="nav-item {{ Request::routeIs('admin.openvpn.list') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.openvpn.list') }}">
                <i class="fa-solid fa-folder-open"></i>
                <span class="ml-2 menu-title">OpenVpn Servers</span>
            </a>
        </li>
        @endif
        @php
            $wireguard_status = \App\Models\AppSetting::where('key', 'wireguard_status')->value('value');
        @endphp
        @if($wireguard_status == 1)
        <li class="nav-item {{ Request::routeIs('admin.wireguard.list') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.wireguard.list') }}">
                <i class="fa-solid fa-adjust"></i>
                <span class="ml-2 menu-title">Wireguard Servers</span>
            </a>
        </li>
        @endif
        @php
            $ikev2_status = \App\Models\AppSetting::where('key', 'ikev2_status')->value('value');
        @endphp
        @if($ikev2_status == 1)
        <li class="nav-item {{ Request::routeIs('admin.ikev.list') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.ikev.list') }}">
                <i class="fa-solid fa-binoculars"></i>
                <span class="ml-2 menu-title">Ikev2 Servers</span>
            </a>
        </li>
        @endif
        @php
            $sstp_status = \App\Models\AppSetting::where('key', 'sstp_status')->value('value');
        @endphp
        @if($sstp_status == 1)
        <li class="nav-item {{ Request::routeIs('admin.sstp.list') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.sstp.list') }}">
                <i class="fa-solid fa-briefcase"></i>
                <span class="ml-2 menu-title">SSTP Servers</span>
            </a>
        </li>
        @endif
        <li class="nav-item {{ Request::routeIs('admin.admob.list') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.admob.list') }}">
                <i class="fa-solid fa-hourglass-start"></i>
                <span class="ml-2 menu-title">Admob</span>
            </a>
        </li>
        <li class="nav-item {{ Request::routeIs('admin.profile') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.profile') }}">
                <i class="fa-regular fa-circle-user"></i>
                <span class="ml-2 menu-title">Profile</span>
            </a>
        </li>
        <li class="nav-item {{ Request::routeIs('admin.orders') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('admin.orders') }}">
                <i class="fa-solid fa-users-gear"></i>
                <span class="ml-2 menu-title">All Subscriptions</span>
            </a>
        </li>
        <li class="nav-item {{ Request::routeIs('settings') ? 'tactive' : '' }}">
            <a class="nav-link" href="{{ route('settings') }}">
                <i class="fa-solid fa-screwdriver-wrench"></i>
                <span class="ml-2 menu-title">App Settings</span>
            </a>
        </li>
    </ul>
</nav>

