<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Models\OpenVpn;
use App\Models\Server;
use App\Models\V2ray;
use App\Models\Wireguard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WireguardController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'link' => 'string|required',
                'country_code' => 'string|required',
                'address' => 'string|required',
                'isPremium' => 'boolean|required',
            ]);

            if ($validator->fails()) {
                return back()->with('not', $validator->errors());
            }

            $server = new Wireguard([
                'name' => $request->input('name'),
                'country_code' => $request->input('country_code'),
                'link' => $request->input('link'),
                'address' => $request->input('address'),
                'isPremium' => $request->input('isPremium'),
            ]);

     
            /* if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $server->image = 'images/'.$imageName;
            } */

            $server->save();

            return back()->with('done', 'Wireguard server created successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());

        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'link' => 'string|required',
                'country_code' => 'string|required',
                'address' => 'string|required',
                'isPremium' => 'boolean|required',
            ]);

            if ($validator->fails()) {
                return back()->with('error', $validator->errors());
            }
            $server = Wireguard::find($id);

            if (! $server) {
                return response()->json(['error' => 'Wireguard server not found'], 404);
            }

            $server->name = $request->input('name', $server->name);
            $server->country_code = $request->input('country_code', $server->country_code);
            $server->link = $request->input('link', $server->link);
            $server->address = $request->input('address', $server->address);
            $server->isPremium = $request->input('isPremium', $server->isPremium);

            /* if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $server->image = 'images/'.$imageName; 
            } */

            $server->save();

            return back()->with('done', 'Wireguard server updated successfully');
        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $server = Wireguard::find($id);

            if (! $server) {
                return response()->json(['error' => 'Server not found'], 404);
            }

            $server->delete();

            return back()->with('done', 'Wireguard server Deleted successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        try {

            $servers = Wireguard::when($request->filled('search'), function ($query) use ($request) {
                $searchTerm = $request->search;

                return $query->where(function ($query) use ($searchTerm) {
                    $query->where('name', 'like', "%$searchTerm%");
                });
            })
            ->paginate(Helpers::getPaginateSetting());

            return view('admin.wireguard', compact('servers'));
        } catch (\Exception $e) {
            return back()->with('not', 'Wireguard server list retrieval failed');

        }
    }

    public function status(Request $request, $id)
    {
        try {
            $server = Wireguard::find($id);
    
            if (! $server) {
                return response()->json(['error' => 'Wireguard not found'], 404);
            }
    
            $server->status = $request->status;
            $server->save();
    
            return response()->json(['success' => 'Wireguard status updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
