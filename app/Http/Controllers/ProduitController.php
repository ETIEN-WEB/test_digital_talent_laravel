<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProduitRequest;
use App\Http\Resources\ProduitEditResource;
use App\Http\Resources\ProduitListResource;
use App\Manager\ImageManager;
use App\Models\Organisation;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $produits = (new Produit())->getProduitList($request->all());
        //return $produits;
        return ProduitListResource::collection($produits);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage. StoreProduit
     */
    public function store(Request $request)
    {
        //
        //return $request->all();

        $input = $request->all();
        $validation = Validator::make($input,[
            'libelle'=>'required|max:500',
            'prix'=>'required|numeric|min:1|max:999999999999',
            'stock'=>'required|numeric|min:1|max:999999999999',
            'organisation'=>'required|min:10|max:80',
        ]);
        if($validation->fails())
        {
            return response(['error'=>$validation->errors()],422);
        }

        $check_cat = Organisation::where('id', $request->organisation)->first();
        if (!$check_cat){
            return response()->json(["msg"=>"Aucune catégorie ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        $produit_data = (new Produit())->prepareData($request->all());
        //return $produit_data;
        $img_path = [];
        if ($request->has('img')){
            $disk = 'public';
            $img_path = ImageManager::processImageUpload(
                $request->img,
                $disk,
                Produit::PHOTO_UPLOAD_PATH
            );
            if ($img_path['retour'] == 0){
                return response()->json(["msg"=>$img_path['msg'], 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
            }else{
                $produit_data['photo'] = $img_path['path'];
            }
        }
        //return $img_path;
        try {
            DB::beginTransaction();
            Produit::create($produit_data);
            DB::commit();
            return response()->json(["msg"=>"Produit creé avec succès", "cls"=>"success", 'retour' => 1]);

        }catch (\Throwable $e){
            DB::rollBack();
            return response()->json(["msg"=>"Quelque chose s'est mal passée", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = (new Produit())->getProduitById($id);
        if (!$article){
            return response()->json(["msg"=>"Aucun produit ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }
        return new ProduitEditResource($article);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //return $request->all();

        $produit = Produit::where('id', $id)->first();
        if (!$produit){
            return response()->json(["msg"=>"Aucune produit ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        $input = $request->all();
        $validation = Validator::make($input,[
            'libelle'=>'required|max:500',
            'prix'=>'required|numeric|min:1|max:999999999999',
            'stock'=>'required|numeric|min:1|max:999999999999',
            'organisation'=>'required|min:10|max:80',
        ]);
        if($validation->fails())
        {
            return response(['error'=>$validation->errors()],422);
        }

        $check_cat = Organisation::where('id', $request->organisation)->first();
        if (!$check_cat){
            return response()->json(["msg"=>"Aucune catégorie ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        $produit_data = (new Produit())->prepareData($request->all());
        //return $produit_data;

        $img_path = [];
        if ($request->has('img')){
            $disk = 'public';
            $img_path = ImageManager::processImageUpload(
                $request->img,
                $disk,
                Produit::PHOTO_UPLOAD_PATH,
                //$produit?->photo,
            );
            if ($img_path['retour'] == 0){
                return response()->json(["msg"=>$img_path['msg'], 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
            }else{
                $produit_data['photo'] = $img_path['path'];
            }
        }
        //return $produit_data;
        //$produit->update($produit_data);

        try {
            DB::beginTransaction();
            $produit->update($produit_data);
            DB::commit();
            return response()->json(["msg"=>"Produit modifié avec succès", "cls"=>"success", 'retour' => 1]);

        }catch (\Throwable $e){
            DB::rollBack();
            return response()->json(["msg"=>"Quelque chose s'est mal passée", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $produit = (new Produit())->getProduitById($id);
        if (!$produit){
            return response()->json(["msg"=>"Aucune produit ne correspond", "cls"=>"warning", 'lag'=>'true']);
        }

        $produit->delete();
        return response()->json(["msg"=>"Produit supprimée avec succès", "cls"=>"success"]);

    }
}
