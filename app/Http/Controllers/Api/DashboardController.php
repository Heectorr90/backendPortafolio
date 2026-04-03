<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dashboard;

class DashboardController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();
        $app = $request->header('X-App');

        $dashboard = Dashboard::create([
            'user_id' => $user->id,
            'app' => $app,
            'name' => $request->name ?? 'Nuevo Dashboard',
            'widgets' => $request->widgets,
        ]);

        return response()->json($dashboard);
    }
    public function index(Request $request)
    {
        $user = auth()->user();
        $app = $request->header('X-App');

        return Dashboard::where('user_id', $user->id)
            ->where('app', $app)
            ->get();
    }
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $app = $request->header('X-App');

        $dashboard = Dashboard::where('id', $id)
            ->where('user_id', $user->id)
            ->where('app', $app)
            ->firstOrFail();

        $dashboard->update([
            'name' => $request->name,
            'widgets' => $request->widgets,
        ]);

        return response()->json($dashboard);
    }
    public function destroy($id, Request $request)
    {
        $user = auth()->user();
        $app = $request->header('X-App');

        $dashboard = Dashboard::where('id', $id)
            ->where('user_id', $user->id)
            ->where('app', $app)
            ->firstOrFail();

        $dashboard->delete();

        return response()->json([
            'message' => 'Dashboard eliminado correctamente',
            'id' => $id
        ]);
    }
}
