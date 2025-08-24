<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Ikev2;
use App\Models\OpenVpn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class IkevController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'country_code' => 'string|required',
                'address' => 'string|required',
                'username' => 'string|required',
                'password' => 'string|required',
                'isPremium' => 'boolean|required',

            ]);

            if ($validator->fails()) {
                return back()->with('not', $validator->errors());
            }

            $server = new Ikev2([
                'name' => $request->input('name'),
                'country_code' => $request->input('country_code'),
                'address' => $request->input('address'),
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

            return back()->with('done', 'Ikev server created successfully');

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
                'address' => 'string|required',
                'username' => 'string|required',
                'password' => 'string|required',
                'isPremium' => 'boolean|required',

            ]);

            if ($validator->fails()) {
                return back()->with('not', $validator->errors());
            } 
           $server = Ikev2::findOrFail($id);
           if (! $server) {
                return response()->json(['error' => 'Server not found'], 404);
            }
            $server->name = $request->input('name', $server->name);
            $server->country_code = $request->input('country_code', $server->country_code);
            $server->address = $request->input('address', $server->address);
            $server->username = $request->input('username', $server->username);
            $server->password = $request->input('password', $server->password);
            $server->isPremium = $request->input('isPremium', $server->isPremium);
            $server->save();
        
            return back()->with('done', 'Ikev server updated or created successfully');
        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
        
    }

    public function destroy($id)
    {
        try {
            $server = Ikev2::find($id);

            if (! $server) {
                return response()->json(['error' => 'Server not found'], 404);
            }

            $server->delete();

            return back()->with('done', 'Ikev server Deleted successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        
        try {

            $servers = Ikev2::when($request->filled('search'), function ($query) use ($request) {
                $searchTerm = $request->search;
                
                return $query->where(function ($query) use ($searchTerm) {
                    $query->where('name', 'like', "%$searchTerm%");
                });
            })
            ->paginate(Helpers::getPaginateSetting());
            
            return view('admin.ikev', compact('servers'));
        } catch (\Exception $e) {
            return back()->with('not', 'Ikev2 server list retrieval failed');

        }
    }

    public function status(Request $request, $id)
    {
        try {
            $server = Ikev2::find($id);
    
            if (! $server) {
                return response()->json(['error' => 'Ikev2 not found'], 404);
            }
    
            $server->status = $request->status;
            $server->save();
    
            return response()->json(['success' => 'Ikev2 status updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
