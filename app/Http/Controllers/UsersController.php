<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
    
        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        
        if ($request->has('email') && !empty($request->email)) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        // $query->with('roles');

        $users = $query->paginate(10);
        $totalUsers = $query->count();

        if ($request->ajax()) {
            return response()->json([
                'table' => view('pages.users.table', compact('users'))->render(),
                'pagination' => view('pages.pagination', ['paginator' => $users])->render(),
                'total' => $totalUsers,
            ]);
        }

        return view('pages.users.index', compact('users', 'totalUsers'));
    }

    public function store(UserRequest $request)
    {
        try {
            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);
        
            $user = User::withTrashed()->where('email', $data['email'])->first();

            if ($user && $user->trashed()) {
                $user->restore();
                $user->update($data); 
            } else {
                $user = User::create($data);
            }

            // if ($request->filled('role')) {
            //     $user->syncRoles($request->input('role'));
            // }

            return response()->json([
                'redirect' => route('users.index'),
                'message' => 'User creado con éxito'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'errors' => $e->errors()
            ], 422);
        }

    }

    public function create()
    {
        // $roles = Role::pluck('name', 'id');
        return view('pages.users.create_edit');
    }
    
    public function edit(User $user)    
    {
        return view('pages.users.create_edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        try {
            $data = $request->validated();
        
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            
            $user->update($data);

            // if ($request->filled('role')) {
            //     $user->syncRoles($request->input('role'));
            // }

            return response()->json([
                'redirect' => route('users.index'),
                'message' => 'User actualizado con éxito'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'errors' => $e->errors()
            ], 422);
        }

    }

    public function destroy(User $user)
    {
        $user->delete();
    
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Usuario eliminado con éxito.']);
        }
    
        return redirect()->route('users.index')->with('success', 'Usuario eliminado con éxito.');
    }

}
