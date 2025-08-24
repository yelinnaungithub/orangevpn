<?php

namespace App\Http\Controllers;

use App;
use App\Models\Admob;
use App\Models\AppSetting;
use App\Models\Ikev;
use App\Models\Ikev2;
use App\Models\OpenVpn;
use App\Models\Sstp;
use App\Models\V2ray;
use App\Models\Wireguard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AllGetApiController extends Controller
{
    public function v2ray(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = V2ray::where('status', 1)->paginate($perPage);

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'V2ray server list retrieval failed'], 500);
        }
    }

    public function freeV2ray(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = V2ray::where('status', 1)->where('isPremium', 0)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'V2ray Server list retrieval failed'], 500);
        }
    }
    public function premiumV2ray(Request $request)
    {
        
        if (!auth()->check() || auth()->user()->isPremium != 1) {
            return response()->json(['error' => 'You are not a preimium user'], 401);
        }
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = V2ray::where('status', 1)->where('isPremium', 1)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'V2ray Server list retrieval failed'], 500);
        }
    }

    public function openvpn(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = OpenVpn::where('status', 1)->paginate($perPage);

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'OpenVpn server list retrieval failed'], 500);
        }
    }

    public function freeOpenvpn(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = OpenVpn::where('status', 1)->where('isPremium', 0)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'OpenVpn Server list retrieval failed'], 500);
        }
    }
    public function premiumOpenvpn(Request $request)
    {
        if (!auth()->check() || auth()->user()->isPremium != 1) {
            return response()->json(['error' => 'You are not a preimium user'], 500);
        }
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = OpenVpn::where('status', 1)->where('isPremium', 1)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'OpenVpn Server list retrieval failed'], 500);
        }
    }

    public function wireguard(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = Wireguard::where('status', 1)->paginate($perPage);

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Wireguard server list retrieval failed'], 500);
        }
    }

    public function freeWireguard(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = Wireguard::where('status', 1)->where('isPremium', 0)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'Wireguard Server list retrieval failed'], 500);
        }
    }
    public function premiumWireguard(Request $request)
    {
        if (!auth()->check() || auth()->user()->isPremium != 1) {
            return response()->json(['error' => 'You are not a preimium user'], 500);
        }
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = Wireguard::where('status', 1)->where('isPremium', 1)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'Wireguard Server list retrieval failed'], 500);
        }
    }

    public function ikev(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = Ikev2::where('status', 1)->paginate($perPage);

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Ikev server list retrieval failed'], 500);
        }
    }

    public function freeIkev2(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = Ikev2::where('status', 1)->where('isPremium', 0)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'Ikev Server list retrieval failed'], 500);
        }
    }
    public function premiumIkev2(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'You are not a preimium user'], 500);
        }
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = Ikev2::where('status', 1)->where('isPremium', 1)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'Ikev Server list retrieval failed'], 500);
        }
    }

    public function sstp(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = Sstp::where('status', 1)->paginate($perPage);

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Sstp server list retrieval failed'], 500);
        }
    }

    public function freeSstp(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);

            $servers = Sstp::where('status', 1)->where('isPremium', 0)->paginate($perPage);

            return response()->json($servers, 200);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'Sstp Server list retrieval failed'], 500);
        }
    }
    public function premiumSstp(Request $request)
    {
        if (!auth()->check() || auth()->user()->isPremium != 1) {
            return response()->json(['error' => 'You are not a preimium user'], 500);
        }
            try {
                $perPage = $request->input('paginate', 10000);
                $servers = Sstp::where('status', 1)->where('isPremium', 1)->paginate($perPage);
            
                return response()->json($servers, 200);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Sstp Server list retrieval failed'], 500);
            }
    }

    public function admob(Request $request)
    {
       
        try {
            $servers = Admob::first();

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Admob list retrieval failed'], 500);
        }
    }

    public function setting()
    {
        try {
            $setting = AppSetting::pluck('value', 'key'); // returns key => value
            return response()->json($setting);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Setting list retrieval failed'], 500);
        }
    }

 

}
