    <?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\User;
//use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $request){
        $inputfields = $request->validate([
            'name' => ['required','min:3','max:6'],
            'email' => 'required',
            'password' => 'required'
        ]);

       
        $inputfields['password'] =($inputfields['password']);

        $user = User::create($inputfields);
        auth()->login($user);

        return redirect('/');

        return 'hello user!!!!!';
    } 

    public function logout(Request $request){
        auth()->logout();
        return redirect('/');
    }

    public function login(Request $request){
        $inputfields = $request->validate([
            "loginname" => 'required',
            "loginpassword" => 'required'
        ]);

        if(auth()->attempt([
            'name' => $inputfields['loginname'],
            'password' => $inputfields['loginpassword']
        ])){
            $request->session()->regenerate();
        }

        return redirect('/'); 
    }
}