<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Manager\ImageManager;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    //
    public function inscription(Request $request)
    {
        //return $request->img;
        $input = $request->all();
        $validation = Validator::make($input,[
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|string|min:5',
            'contact' => 'required|digits:3',
        ]);
        if($validation->fails())
        {
            return response(['error'=>$validation->errors()],422);
        }

        /*$check_user = User::where('email', $request->email)->count();
        if ($check_user >= 1 ) {
            throw ValidationException::withMessages([
                'email' => ['Ce mail est déjà utilisé!']
            ]);
        }*/

        $user_data = (new User())->prepareData($request->all());
        if ($request->has('img')){
            $disk = 'public';
            $user_data['img'] = ImageManager::storeBase64Image(
                $request->img,
                $disk,
                User::PHOTO_UPLOAD_PATH
            );
        }

        //return $user_data;

        try {
            DB::beginTransaction();
            $user = User::create($user_data);
            //return $user;

            DB::commit();
            return response()->json(["msg"=>"Votre compte a été creé avec succès",
                "cls"=>"success", 'retour' => 1, 'email'=>$user->email]);

        }catch (\Throwable $e){
            DB::rollBack();
            return response()->json(["msg"=>"Quelque chose s'est mal passée", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }
    }

    public function login(Request $request)
    {
        $input = $request->all();
        $validation = Validator::make($input,[
            //'contact' => 'required|numeric',
            'email' => 'required|email|string',
            'password' => 'required|string',
        ]);
        if($validation->fails())
        {
            return response()->json(['error'=>$validation->errors()],422);
        }


        if (auth()->attempt(['email'=>$request->email,'password'=>$request->password])) {
            $user = Auth::user();
            $token = $user->createToken('main')->plainTextToken;

            return response([
                'message' => 'Connection réussie',
                'user' => $user,
                'token' => $token,
                'retour' => 1
            ]);

        } else {
            /*throw ValidationException::withMessages([
                'erreur' => ['Les informations entrées ne sont pas correctes']
            ]);*/
            //return response(['error'=>'Email ou mot de passe incorrecte', 'retour' => 1],401);

            return response()->json(['error'=> ['msg'=>"Email ou mot de passe incorrecte"]],422);

        }


    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $user->currentAccessToken()->delete();

        return response([
            'success' => true
        ]);
    }


    public function get_login()
    {
        return 'vous êtes pas connecté';
    }

}
