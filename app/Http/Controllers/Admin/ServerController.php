<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Server;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServerController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'country_code' => 'string|nullable',
                'name' => 'required|string',
                'link' => 'string|nullable',
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048|nullable',
                'isPremium' => 'boolean|nullable',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 400);
            }

            $server = new Server([
                'country_code' => strtolower($request->input('country_code')),
                'name' => $request->input('name'),
                'link' => $request->input('link'),
                'isPremium' => $request->input('isPremium'),
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName); // Move image to public/images directory
                $server->image = 'images/'.$imageName; // Save the image path to the database
            }

            $server->save();

            return back()->with('done', 'Server created successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());

        }
    }

    public function update(Request $request, $id)
    {
        try {
            $server = Server::find($id);

            if (! $server) {
                return response()->json(['error' => 'Server not found'], 404);
            }

            $server->country_code = strtolower($request->input('country_code', $server->country_code));
            $server->name = $request->input('name', $server->name);
            $server->link = $request->input('link', $server->link);
            $server->isPremium = $request->input('isPremium', $server->isPremium);

            // Handle image update
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time().'.'.$image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName); // Move image to public/images directory
                $server->image = 'images/'.$imageName; // Save the image path to the database
            }

            $server->save();

            return back()->with('done', 'Server updated successfully');
        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $server = Server::find($id);

            if (! $server) {
                return response()->json(['error' => 'Server not found'], 404);
            }

            $server->delete();

            return back()->with('done', 'Server Deleted successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        try {

            $servers = Server::when($request->filled('search'), function ($query) use ($request) {
                $searchTerm = $request->search;

                return $query->where(function ($query) use ($searchTerm) {
                    $query->where('name', 'like', "%$searchTerm%")->orWhere('address', 'like', "%$searchTerm%");
                });
            })
                ->latest()->paginate(Helpers::getPaginateSetting());

            return view('admin.servers', compact('servers'));
        } catch (\Exception $e) {
            return back()->with('not', 'Server list retrieval failed');

        }
    }
}
