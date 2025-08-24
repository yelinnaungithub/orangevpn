<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Models\OpenVpn;
use App\Models\Server;
use App\Models\Sstp;
use App\Models\V2ray;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SstpController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'country_code' => 'string|required',
                'hostname' => 'string|required',
                'portname' => 'string|required',
                'username' => 'string|required',
                'password' => 'string|required',
                'isPremium' => 'boolean|nullable',
            ]);

            if ($validator->fails()) {
                return back()->with('not', $validator->errors());
            }

            $server = new Sstp([
                'name' => $request->input('name'),
                'country_code' => $request->input('country_code'),
                'hostname' => $request->input('hostname'),
                'portname' => $request->input('portname'),
                'username' => $request->input('username'),
                'password' => $request->input('password'),
                'isPremium' => $request->input('isPremium'),
            ]);

     
           /*  if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $server->image = 'images/'.$imageName;
            } */

            $server->save();

            return back()->with('done', 'SSTP server created successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());

        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'country_code' => 'string|required',
                'hostname' => 'string|required',
                'portname' => 'string|required',
                'username' => 'string|required',
                'password' => 'string|required',
                'isPremium' => 'boolean|nullable',
            ]);

            if ($validator->fails()) {
                return back()->with('not', $validator->errors());
            }
            $server = Sstp::find($id);

            if (! $server) {
                return response()->json(['error' => 'SSTP server not found'], 404);
            }

            $server->name = $request->input('name', $server->name);
            $server->country_code = $request->input('country_code', $server->country_code);
            $server->hostname = $request->input('hostname', $server->hostname);
            $server->portname = $request->input('portname', $server->portname);
            $server->username = $request->input('username', $server->username);
            $server->password = $request->input('password', $server->password);
            $server->isPremium = $request->input('isPremium', $server->isPremium);

            /* if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $server->image = 'images/'.$imageName; 
            } */

            $server->save();

            return back()->with('done', 'SSTP server updated successfully');
        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $server = Sstp::find($id);

            if (! $server) {
                return response()->json(['error' => 'Server not found'], 404);
            }

            $server->delete();

            return back()->with('done', 'SSTP server Deleted successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        try {

            $servers = Sstp::when($request->filled('search'), function ($query) use ($request) {
                $searchTerm = $request->search;

                return $query->where(function ($query) use ($searchTerm) {
                    $query->where('name', 'like', "%$searchTerm%");
                });
            })
            ->paginate(Helpers::getPaginateSetting());

            return view('admin.sstp', compact('servers'));
        } catch (\Exception $e) {
            return back()->with('not', 'SSTP server list retrieval failed');

        }
    }

    public function status(Request $request, $id)
    {
        try {
            $server = Sstp::find($id);
    
            if (! $server) {
                return response()->json(['error' => 'Sstp not found'], 404);
            }
    
            $server->status = $request->status;
            $server->save();
    
            return response()->json(['success' => 'Sstp status updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
