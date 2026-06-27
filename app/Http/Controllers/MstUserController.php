<?php

namespace App\Http\Controllers;

use App\Models\mst_user;
use Illuminate\Http\Request;
use App\Services\MstUserService;
use Illuminate\Database\QueryException;

class MstUserController extends Controller
{

    public function __construct(public MstUserService $mstUserService)
    {
        $this->mstUserService = $mstUserService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userData = mst_user::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->when($request->role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'get user data successfully',
            'data' => $userData
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:mst_user,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,rt'
        ]);
        $userData = $this->mstUserService->createUser($validated);
        return response()->json([
            'success' => true,
            'message' => 'user created successfully',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $userData = mst_user::find($id);
        if (!$userData) {
            return response()->json([
                'success' => false,
                'message' => 'user not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'get user data successfully',
            'data' => $userData
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:mst_user,email,' .$id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,rt'
        ]);
        $userData = $this->mstUserService->updateUser($id, $validated);

        if (!$userData) {
            return response()->json([
                'success' => false,
                'message' => 'user not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'user updated successfully',
            'data' => $userData
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $this->mstUserService->deleteUser($id);
            return response()->json([
                'success' => true,
                'message' => 'user deleted successfully',
            ], 200);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user: masih memiliki data terkait',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
