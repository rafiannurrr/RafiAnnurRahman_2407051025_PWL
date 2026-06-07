<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{
  public function index()
  {
  $users = [
  [
  'nama' => 'Raf Annur',
  'npm' => '2407051025',
  'jurusan' => 'Ilmu Komputer',
  'prodi' => 'D3 Manajemen Informatika'
  ],
  [
  'nama' => 'Raf Annur',
  'npm' => '2407051025',
  'jurusan' => 'Ilmu Komputer',
  'prodi' => 'S1 Ilmu Komputer'
  ],
  [
  'nama' => 'Raf Annur',
  'npm' => '2407051025',
  'jurusan' => 'Ilmu Komputer',
  'prodi' => 'S1 Teknologi Informasi'
  ],
  [
  'nama' => 'Raf Annur',
  'npm' => '2407051025',
  'jurusan' => 'Ilmu Komputer',
  'prodi' => 'S1 Teknologi Informasi'
  ]
  ];

  return view('user-management', compact('users'));
  }
}