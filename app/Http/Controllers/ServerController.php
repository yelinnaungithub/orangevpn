<?php

namespace App\Http\Controllers;

use App\Models\Server;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ServerController extends Controller
{
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'country_code' => 'string|nullable',
                'name' => 'required|string',
                'address' => 'string|nullable',
                'link' => 'string|nullable',
                'connections' => 'integer|nullable',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 400);
            }

            $server = Server::updateOrCreate(
                [
                    'address' => $request->input('address'),
                ],
                array_filter([
                    'country_code' => $request->input('country_code'),
                    'name' => $request->input('name'),
                    'link' => $request->input('link'),
                    'connections' => $request->input('connections'),
                ])
            );

            return response()->json(['message' => 'Server created successfully', 'server' => $server], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = Server::paginate($perPage);

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server list retrieval failed'], 500);
        }
    }

    public function list(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = Server::orderBy('connections')
                ->paginate($perPage)
                ->through(function ($server) {
                    $server->link = $this->RSAEncode($server->link);
                    $server->image = $server->image ?: "/images/countries/{$server->country_code}.png";

                    return $server;
                });

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server list retrieval failed'], 500);
        }
    }

    private function RSAEncode($string): string
    {
        $publicKey = '-----BEGIN PUBLIC KEY-----
MIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEA6fPmm1vPuK98J7cYys8d
kMdxj7UCO8zyVhdNcHXjYK972Z7l8EBk5W3GTKZlUysqfiGFFjACEjPWUrljzwit
CgJjcftf1a6W6W7tt82+9/IsGMl0s4e6c+hRZnARjibqaV6YTZ/jg1M9Z2wdicPq
BYVQyftzJQrtdF/cYWbtGHkXO5CSXCgjOMYd6kfXyzhMG7OGDBQUrneUtB+aKH+y
gbBqOeKLWK4rqBjJIb7tzJ9Okgs4E14ClJizHXz8Y8S39YKtiay83wBFBwaX0xsP
cSVmngdPZtqpXiNfxT1WiC9hsnKnih/LCSZ2uXRoPjBAUHgLmm+8mrfXbItPwtrM
/D+dTUyxG8ZDBJllsWPt+qJHK8bbewnYr3ivIqyIv6x43PUsxJGSVEqEsuBL3oox
wzv1bYOOGYX0srxPTtkx80muCxSCT0WeptntBMrJEY8AGUjCcuQ8lk9R9+TVNADs
xSoksPhfL2/oaHXEI6DyxBajSvB4SfKiYJdVEAxSIF8o/Uykn9bpqAloIM/Kyxj0
UBNiBc90HdbueAYpyRlBg9G1EiVLVnTftBF/U3mCb14OxnUqIDyZmcbu7rWsDrRu
1qS0fv1LbD0fbOXoXK1jR+j0RBwipHkVkxvlTsEhtsMnz9jGrA0df1w+m1THXmcQ
hU/fZSCRLbEuktpH5D9y9iUCAwEAAQ==
-----END PUBLIC KEY-----';

        $publicKey = openssl_pkey_get_public($publicKey);
        openssl_public_encrypt($string, $encrypted, $publicKey);

        return base64_encode($encrypted);
    }

    public function show($id)
    {
        try {
            $server = Server::find($id);

            if (! $server) {
                return response()->json(['error' => 'Server not found'], 404);
            }

            $server->link = $this->RSAEncode($server->link);

            return response()->json($server);
        } catch (\Exception) {
            return response()->json(['error' => 'Server retrieval failed'], 500);
        }
    }

    public function stat(Request $request)
    {
        try {
            Server::where('address', $request->input('address'))
                ->update(['connections' => $request->input('connections')]);

            return response()->json([
                'status_code' => 200,
                'message' => 'Server stat updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['status_code' => 500, 'error' => 'Server retrieval failed'], 500);
        }
    }
    public function freeServer(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = Server::where('isPremium', 0)->orderBy('connections')
                ->paginate($perPage)
                ->through(function ($server) {
                    $server->link = $this->RSAEncode($server->link);
                    $server->image = $server->image ?: "/images/countries/{$server->country_code}.png";

                    return $server;
                });

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server list retrieval failed'], 500);
        }
    }
    public function premiumServer(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            $servers = Server::where('isPremium', 1)->orderBy('connections')
                ->paginate($perPage)
                ->through(function ($server) {
                    $server->link = $this->RSAEncode($server->link);
                    $server->image = $server->image ?: "/images/countries/{$server->country_code}.png";

                    return $server;
                });

            return response()->json($servers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server list retrieval failed'], 500);
        }
    }
    public function premiumServerUser(Request $request)
    {
        try {
            $perPage = $request->input('paginate', 10000);
            if (Auth::user()->isPremium == 1) {
                $servers = Server::where('isPremium', 1)->orderBy('connections')
                ->paginate($perPage)
                ->through(function ($server) {
                    $server->link = $this->RSAEncode($server->link);
                    $server->image = $server->image ?: "/images/countries/{$server->country_code}.png";

                    return $server;
                });

            return response()->json($servers);
            }else{
                return response()->json(['error' => 'You are not a premium user'], 200);
            } 
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server list retrieval failed'], 500);
        }
    }
}
