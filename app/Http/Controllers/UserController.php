<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use DB;
use Exception;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('users.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        $data['user_id'] = auth()->user()->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $roles = $data['roles'];
        unset($data['roles']);

        try {
            DB::beginTransaction();
            $data['photo'] = FileHelper::upload_file($request, null, 'photo');
            $user = User::create($data);
            $insertRoles = [];

            foreach ($roles as $role) {
                $insertRoles[] = [
                    'name' => $role,
                    'user_id' => $user->id
                ];
            }

            Role::insert($insertRoles);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.add_success')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $detail = User::findOrFail($id);
        return view('users.form', compact('detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();
        $data['updated_at'] = date('Y-m-d H:i:s');

        if ($data['password'] == null) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }
        $roles = $data['roles'];
        unset($data['roles']);

        try {
            DB::beginTransaction();
            $data['photo'] = FileHelper::upload_file($request, $user->photo, 'photo', true);
            $user->update($data);
            $insertRoles = [];
            Role::where('user_id', $user->id)->delete();

            foreach ($roles as $role) {
                $insertRoles[] = [
                    'name' => $role,
                    'user_id' => $user->id
                ];
            }

            Role::insert($insertRoles);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.update_success')]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $detail = User::findOrFail($id);
        try {
            $detail->delete();
        } catch (Exception $e) {
            Log::error($e);
            return response()->json(['error' => __('form.error')]);
        }

        return response()->json(['success' => __('form.delete_success')]);
    }

    public function get_api()
    {
        $keyword = request()->q ?? "";

        $data = User::select('id', 'name as text')->orderBy('name', 'ASC')->where('name', 'LIKE', "%{$keyword}%")->get();

        return response()->json(['results' => $data]);
    }

    public function get_datatable(Request $request)
    {
        $users = User::with('user')->select('*')->skip($request->start)->take($request->length);
        $recordsFiltered = User::select('*');
        if ((int) $request->order[0]['column'] > 0) {
            foreach ($request->order[0]['column'] as $i => $value) {
                $users->orderBy($request->order[$i]['column'], $request->order[$i]['dir']);
            }
        }

        foreach ($request->columns as $key => $value) {
            if ($request->columns[$key]['searchable'] === "false" || $request->columns[$key]['searchable'] === false) continue;
            $users->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
            $recordsFiltered->where($request->columns[$key]['name'], 'LIKE', "%{$request->search["value"]}%");
        }

        $recordsTotal = User::count();

        $data = [];
        foreach ($users->get() as $key => $value) {
            $roles = "";

            foreach ($value->roles as $role) {
                $roles .=  $role->name . ", ";
            }

            $roles = substr($roles, 0, -2);
            $data[] = [
                $request->start + $key + 1,
                "<img class='image-users' src='" . asset('storage/photo/' . $value->photo) . "' />",
                $value->nip,
                $value->name,
                $value->unit_kerja->name ?? "-",
                "<span class='badge bg-primary'>" . $roles . "</span>",
                $value->jabatan_dalam_tim,
                $value->user->name ?? "-",
                date('d-m-Y H:i:s', strtotime($value->created_at)),
                '<div class="btn-group">
                    <a href="#" class="text-warning btn-form-modal"
                        data-action="' . route('users.update', $value->id) . '"
                        data-nip="' . $value->nip . '" data-name="' . $value->name . '" 
                        data-email="' . $value->email . '" data-unit-kerja-id="' . ($value->unit_kerja->id ?? "") . '" 
                        data-unit-kerja-name="' . ($value->unit_kerja->name ?? "") . '" data-jabatan-id="' . ($value->jabatan->id ?? "") . '" 
                        data-jabatan-name="' . ($value->jabatan->name ?? "") . '" data-jabatan_dalam_tim="' . ($value->jabatan_dalam_tim ?? "") . '" 
                        data-golongan="' . $value->golongan . '" data-status_pegawai="' . $value->status_pegawai . '" 
                        data-phone="' . $value->phone . '" data-photo="' . $value->photo . '" 
                        data-roles="' . $roles . '" data-toggle="tooltip" data-original-title="Edit Pengguna">
                        <span class="fas fa-edit"></span>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="text-danger delete-action-button"
                        data-action="' . route('users.destroy', $value->id) . '"
                        data-name="' . $value->name . '" title="Hapus data pengguna"
                        data-socket-name="users" data-toggle="tooltip" data-original-title="Delete Pengguna">
                        <span class="fas fa-trash"></span>
                    </a>
                </div>',
            ];
        }

        return response()->json([
            "draw" => $request->draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered->count(),
            "data" => $data
        ]);
    }
}
