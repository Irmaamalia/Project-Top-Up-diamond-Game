<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

   
    public function index(){
       return view('admin.dashboard_admin');
       
 }
    public function operator(){
        return view('operator.dashboard_operator');
     }
     public function admin_tampil_operator() {
      $operators = User::where('role', 'operator')->get();
      return view('admin.operator', compact('operators'));
  }
  
   public function tambah_operator() {
      return view('admin.tambah_operator');
   }
   public function proses_operator(Request $request) {
      $request->validate([
         'name' => 'required',
         'email' => 'required|email|unique:users,email',
         'password' => 'required|min:5',
         'role' => 'required|in:user,operator,admin',
      ]);
      $data_operator['name'] = $request->name;
      $data_operator['email'] = $request->email;
      $data_operator['password'] = Hash::make($request->password);

      User::create($data_operator);
      $register = [
         'email' => $request->email,
         'password' => $request->password
      ];
      if(Auth::attempt($register)){
         return redirect()->route('tambah_operator');
      }else{
         return redirect()->route('tambah_operator')->with('failed, email atau password salah');
      }
   }

   // Tampilkan form edit operator
public function edit_operator($id) {
   $operator = User::findOrFail($id);
   return view('admin.edit_operator', compact('operator'));
}

// Proses update operator
   public function update_operator(Request $request, $id) {
      $request->validate([
         'name' => 'required',
         'email' => 'required|email|unique:users,email,' . $id,
         'password' => 'nullable|min:5',
         'role' => 'required|in:user,operator,admin',
      ]);

      $operator = User::findOrFail($id);
      $operator->name = $request->name;
      $operator->email = $request->email;
      $operator->role = $request->role;

      // Jika password diisi, update password
      if ($request->filled('password')) {
         $operator->password = Hash::make($request->password);
      }

      $operator->save();

      return redirect('/admin_operator')->with('success', 'Data operator berhasil diperbarui');
   }
   public function hapus_operator($id){
      User::where('id', $id)->delete();
      return redirect('/admin_operator');
  }

}
