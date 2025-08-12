<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
  
    public function showUsers()
    {


        $users = DB::table('users')->get();
        return view('allusers', ['data' => $users]);

        // $users = DB::table('users')->get();
        //return $users;  
        // foreach ($users as $user) {
        //     echo $user->name . '<br>';
        // }

    }
    public function singleUser(string $id)
    {
        $user = DB::table('users')->where('id', $id)->get();
        return view('user', ['data' => $user]);
    }
    public function addUser(Request $req)
    {
        $user = DB::table('users')
            ->insertOrIgnore([
                [
                    'name'  => $req->name,
                    'email' => $req->email,
                    'age'   => $req->age,
                    'city'  => $req->city,
                    'created_at' => now(),
                    'updated_at' => now()

                ]
            ]);

        if ($user) {
        return redirect()->route('Home')->with('success', 'Data Successfully Added.');
    } else {
        return redirect()->route('Home')->with('error', 'Data not added.');
    }
}
    
public function updatePage(string $id)
{
    $user = DB::table('users')->find($id);

    return view('updateuser', ['data' => $user]);
}

    public function updateUser(Request $req,$id)
    {
        $user = DB::table('users')
            ->where('id', $id)
            ->update([
                 'name'  => $req->name,
                    'email' => $req->email,
                    'age'   => $req->age,
                    'city'  => $req->city,
                    'created_at' => now(),
                    'updated_at' => now()
            ]);

       if ($user) {
    return redirect()->route('Home')->with('success', 'Data Successfully Updated.');
} else {
    return redirect()->route('Home')->with('error', 'No Data Updated.');
}

    }
    public function deleteUser(string $id)
{
    $deleted = DB::table('users')
        ->where('id', $id)
        ->delete();

    if ($deleted) {
        return redirect()->route('Home')->with('success', 'Data Successfully Deleted.');
    } else {
        return redirect()->route('Home')->with('error', 'No Data Deleted.');
    }
}
}
