<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProducteurListResource;
use App\Manager\ImageManager;
use App\Models\Organisation;
use App\Models\Producteur;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProducteurController extends Controller
{
    //
    public function index(Request $request)
    {
        $producteurs = (new Producteur())->getProducteurList($request->all());
        //return $producteurs;
        return ProducteurListResource::collection($producteurs);
    }

    public function store(Request $request)
    {
        //return $request->all();

        $input = $request->all();
        $validation = Validator::make($input,[
            'nom'=>'required|max:500',
            'prenoms'=>'required|max:500',
            'contact' => 'required|digits:10',
            'village'=>'required|max:500',
            'organisation'=>'required|min:10|max:80',

        ]);
        if($validation->fails())
        {
            return response(['error'=>$validation->errors()],422);
        }

        $check_cat = Organisation::where('id', $request->organisation)->first();
        if (!$check_cat){
            return response()->json(["msg"=>"Aucune organisation ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        $producteur_data = (new Producteur())->prepareData($request->all(), Auth::user());
        //return $producteur_data;

        try {
            DB::beginTransaction();
            Producteur::create($producteur_data);
            DB::commit();
            return response()->json(["msg"=>"Producteur creé avec succès", "cls"=>"success", 'retour' => 1]);

        }catch (\Throwable $e){
            DB::rollBack();
            return response()->json(["msg"=>"Quelque chose s'est mal passée", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }
    }

    public function update(Request $request, string $id)
    {
        //return $request->all();

        $producteur = Producteur::where('id', $id)->first();
        if (!$producteur){
            return response()->json(["msg"=>"Aucun producteur ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        $input = $request->all();
        $validation = Validator::make($input,[
            'nom'=>'required|max:500',
            'prenoms'=>'required|max:500',
            'contact' => 'required|digits:10',
            'village'=>'required|max:500',
            'organisation'=>'required|min:10|max:80',
        ]);
        if($validation->fails())
        {
            return response(['error'=>$validation->errors()],422);
        }

        $check_organisation = Organisation::where('id', $request->organisation)->first();
        if (!$check_organisation){
            return response()->json(["msg"=>"Aucune organisation ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        $producteur_data = (new Producteur())->prepareUpdateData($request->all());
        //return $producteur_data;
        $producteur->update($producteur_data);

        try {
            DB::beginTransaction();
            $producteur->update($producteur_data);
            DB::commit();
            return response()->json(["msg"=>"Producteur modifié avec succès", "cls"=>"success", 'retour' => 1]);

        }catch (\Throwable $e){
            DB::rollBack();
            return response()->json(["msg"=>"Quelque chose s'est mal passée", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }
    }

    public function desable(string $id)
    {
        //return $id;

        $producteur = (new Producteur())->getProducteurById($id);
        if (!$producteur){
            return response()->json(["msg"=>"Aucun producteur ne correspond", "cls"=>"warning", 'lag'=>'true']);
        }

        $message = "";

        if ($producteur->status == 1){
            $producteur->update(['status'=>0]);
            $message = "Producteur désactivé avec succès";
        }else{
            $producteur->update(['status'=>1]);
            $message= "Producteur activé avec succès";

        }

        return response()->json(["msg"=>$message, "cls"=>"success"]);

    }


}
