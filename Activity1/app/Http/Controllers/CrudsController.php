<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Crud;
class CrudsController extends Controller
{
   public function store(Request $request)
   {
      $data = $request->validate([
         'first_name' => 'required',
         'last_name' => 'required',
         'gender' => 'required',
         'qualification' => 'required'
      ]);

      Crud::create($data);

      return redirect()->route('users.index');
   }

   public function index()
   {
      $cruds = Crud::all();
      return view('index', compact('cruds'));
   }

   public function edit(int $id)
   {
      $crud = Crud::findOrFail($id);
      return view('edit', compact('crud'));
   }

   public function update(Request $request, int $id)
   {
      $data = $request->validate([
         'first_name' => 'required',
         'last_name' => 'required',
         'gender' => 'required',
         'qualification' => 'required'
      ]);

      $crud = Crud::findOrFail($id);
      $crud->update($data);

      return redirect()->route('users.index');
   }

   public function destroy(int $id)
   {
      $crud = Crud::findOrFail($id);
      $crud->delete();

      return redirect()->route('users.index');
   }

}
