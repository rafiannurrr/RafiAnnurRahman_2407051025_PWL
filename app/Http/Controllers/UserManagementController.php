<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public $userModel;
    public $kelasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    public function index()
    {
        $users = $this->userModel->getUser();
        $kelas = $this->kelasModel->getKelas();

        return view('user-management', compact('users', 'kelas'));
    }

    public function create()
    {
        $kelas = $this->kelasModel->getKelas();

        return view('user-management-create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $this->userModel->create([
            'nama' => $request->nama,
            'npm' => $request->npm,
            'kelas_id' => $request->kelas_id
        ]);

        return redirect()->route('user-management.index');
    }

    public function update(Request $request, $id)
    {
        $user = UserModel::findOrFail($id);

        $user->update([
            'nama' => $request->nama,
            'npm' => $request->npm,
            'kelas_id' => $request->kelas_id
        ]);

        return redirect()->route('user-management.index');
    }

    public function destroy($id)
    {
        $user = UserModel::findOrFail($id);

        $user->delete();

        return redirect()->route('user-management.index');
    }
}