<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrganisationListResource;
use App\Manager\ImageManager;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrganisationController extends Controller
{
    //
    public function index(Request $request)
    {
        //return $request->all();
        $organisations = (new Organisation())->getCategorieList($request->all());
        return OrganisationListResource::collection($organisations);
    }

    public function list_for_form()
    {
        $organisations = (new Organisation())->getOrganisationListForForm();
        return response()->json($organisations);
    }

    public function store(Request $request)
    {

        $input = $request->all();
        $validation = Validator::make($input,[
            'libelle' => 'required|max:255',
        ]);
        if($validation->fails())
        {
            return response(['error'=>$validation->errors()],422);
        }

        $categorie_data = (new Organisation())->prepareData($request->all());

        //return $categorie_data;

        try {
            DB::beginTransaction();
            Organisation::create($categorie_data);
            DB::commit();
            return response()->json(["msg"=>"Catégorie creé avec succès",
                "cls"=>"success", 'retour' => 1]);

        }catch (\Throwable $e){
            DB::rollBack();
            return response()->json(["msg"=>"Quelque chose s'est mal passée", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }
    }

    public function update(Request $request, $id)
    {

        $organisation = Organisation::where('id', $id)->first();
        if (!$organisation){
            return response()->json(["msg"=>"Aucune catégorie ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        //return $organisation;

        $input = $request->all();
        $validation = Validator::make($input,[
            'libelle' => 'required|max:255',
        ]);
        if($validation->fails())
        {
            return response(['error'=>$validation->errors()],422);
        }

        // Check if the post title is alredy used
        $categorie_existe = Organisation::where('id', '!=', $organisation->id)->where('libelle', $request->libelle)->count();

        if ($categorie_existe >= 1 ){
            return response()->json(["msg"=>"Cet libelle existe déjà", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }

        $categorie_data = (new Organisation())->prepareData($request->all());

        //return $categorie_data;

        try {
            DB::beginTransaction();
            $organisation->update($categorie_data);
            DB::commit();
            return response()->json(["msg"=>"Catégorie modifié avec succès",
                "cls"=>"success", 'retour' => 1]);

        }catch (\Throwable $e){
            DB::rollBack();
            return response()->json(["msg"=>"Quelque chose s'est mal passée", 'retour' => 0, "cls"=>"warning", 'lag'=>'true']);
        }
    }

    public function destroy(string $id)
    {

        $organisation = (new Organisation())->getCategorieById($id);
        if (!$organisation){
            return response()->json(["msg"=>"Aucune organisation ne correspond", "cls"=>"warning", 'lag'=>'true']);
        }

        $organisation->delete();
        return response()->json(["msg"=>"Organisation supprimée avec succès", "cls"=>"success"]);

    }

}
