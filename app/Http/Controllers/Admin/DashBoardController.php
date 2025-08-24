<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admob;
use App\Models\Ikev2;
use App\Models\OpenVpn;
use App\Models\Server;
use App\Models\Sstp;
use App\Models\User;
use App\Models\V2ray;
use App\Models\Wireguard;
use Illuminate\Http\Request;

class DashBoardController extends Controller
{
    public function index()
    {
        $totalServers = Server::count();
        $activeServersCountLast1Hour = Server::activeServersCountLast1Hour();
        $registeredServersPercentageLast1Hour = Server::registeredServersPercentageLast1Hour();
        $totalV2rayServers = V2ray::count();
        $openVpnServers = OpenVpn::count();
        $wireguardServers = Wireguard::count();
        $ikev2Servers = Ikev2::count();
        $sstpServers = Sstp::count();
        $admobServers = Admob::count();
        $activeUsers = User::activeUsers()->count();
        $users = User::count();
        $subscriptions = User::where('isPremium', 1)->count();

        $registeredUsersCount = User::registeredUsersCountLast30Days();
        $activeUsersCount = User::activeUsersCountLast1Hour();
        $registeredUsersPercentage = User::registeredUsersPercentageLast30Days();
        $activeUsersPercentage = User::activeUsersPercentageLast1Hour();

        $counts = [

            'serversCount' => $totalServers,
            'serversadded' => $activeServersCountLast1Hour,
            'serversaddedLast1HourCount' => $registeredServersPercentageLast1Hour,
            'users' => $users,
            'subscriptions' => $subscriptions,
            'activeUsers' => $activeUsers,
            'registeredUsersCount' => $registeredUsersCount,
            'registeredUsersPercentage' => $registeredUsersPercentage,
            'activeUsers1hrCount' => $activeUsersCount,
            'activeUsers1hrPercentage' => $activeUsersPercentage,
            'totalV2rayServers' => $totalV2rayServers,
            'openVpnServers' => $openVpnServers,
            'wireguardServers' => $wireguardServers,
            'ikev2Servers' => $ikev2Servers,
            'sstpServers' => $sstpServers,
            'admobServers' => $admobServers
        ];

        return view('dashboard', compact('counts'));
    }

    public function users(Request $request)
    {
        $online = User::when($request->filled('search'), function ($query) use ($request) {
            $searchTerm = $request->search;

            return $query->where(function ($query) use ($searchTerm) {
                $query->where('email', 'like', "%$searchTerm%")
                    ->orWhere('name', 'like', "%$searchTerm%");
            });
        })
            ->latest()->paginate(10);

        return view('users', compact('online'));
    }
}
