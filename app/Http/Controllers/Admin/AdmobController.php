<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Admob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdmobController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'boolean|required',
            ]);

            if ($validator->fails()) {
                return back()->with('not', $validator->errors());
            }

            $server = new Admob([
                'status' => $request->input('status'),
                'banner_ads_id' => $request->input('banner_ads_id'),
                'interstistial_ads_id' => $request->input('interstistial_ads_id'),
                'rewarded_app_id' => $request->input('rewarded_app_id'),
            ]);

            $server->save();

            return back()->with('done', 'Admob created successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());

        }
    }

    public function update(Request $request, $id)
    {
        try {
            $server = Admob::find($id);

            if (! $server) {
                return response()->json(['error' => 'Admob not found'], 404);
            }

            $server->status = $request->input('status', $server->status);
            $server->banner_ads_id = $request->input('banner_ads_id', $server->banner_ads_id);
            $server->interstistial_ads_id = $request->input('interstistial_ads_id', $server->interstistial_ads_id);
            $server->rewarded_app_id = $request->input('rewarded_app_id', $server->rewarded_app_id);


            $server->save();

            return back()->with('done', 'Admob updated successfully');
        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $server = Admob::find($id);

            if (! $server) {
                return response()->json(['error' => 'Admob not found'], 404);
            }

            $server->delete();

            return back()->with('done', 'Admob Deleted successfully');

        } catch (\Exception $e) {
            return back()->with('not', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        try {

            $servers = Admob::when($request->filled('search'), function ($query) use ($request) {
                $searchTerm = $request->search;

                return $query->where(function ($query) use ($searchTerm) {
                    $query->where('banner_ads_id', 'like', "%$searchTerm%")->orWhere('interstistial_ads_id', 'like', "%$searchTerm%");
                });
            })
                ->latest()->paginate(Helpers::getPaginateSetting());

            return view('admin.admob', compact('servers'));
        } catch (\Exception $e) {
            return back()->with('not', 'Admob list retrieval failed');

        }
    }

    public function status(Request $request, $id)
    {
        try {
            $server = Admob::find($id);
    
            if (! $server) {
                return response()->json(['error' => 'Admob not found'], 404);
            }
    
            $server->status = $request->status;
            $server->save();
    
            return response()->json(['success' => 'Admob status updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
