<?php

namespace App\Http\Controllers;

use App\Http\Resources\DetailVenteListResource;
use App\Http\Resources\VenteDetail;
use App\Http\Resources\VenteDetailResource;
use App\Http\Resources\VenteEditResource;
use App\Http\Resources\VenteListResource;
use App\Models\DetailVente;
use App\Models\Producteur;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $producteurs = (new Vente())->getVenteList($request->all());
        //return $producteurs;
        return VenteListResource::collection($producteurs);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        //$order = (new Vente())->placeOrder($request->all(), auth()->user());
        //return $order;

        try {
            DB::beginTransaction();
            $order = (new Vente())->placeOrder(null, $request->all(), auth()->user());
            DB::commit();
            return response()->json(["msg"=>"Vente éffectué avec succès", 'cls'=>'success', 'flag'=>1, 'order_id'=>$order->id]);
        } catch (\Throwable $e){
            info('ORDER_PLACED_FAILED', ['message'=>$e->getMessage(), $e]);

            DB::rollBack();
            return response()->json(["msg"=>$e->getMessage(), 'cls'=>'warning']);

        }

        // order
        // customer
        // order_product
        //return $request->all();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vente = (new Vente())->getVenteById($id);
        if (!$vente){
            return response()->json(["msg"=>"Aucune vente ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }
        $detail_vente = (new DetailVente())->getDetailVenteByVenteId($id);
        return [
            'vente_to_edit'=> new VenteEditResource($vente),
            //'details_vente' => $detail_vente,
            'details_vente' => DetailVenteListResource::collection($detail_vente),
        ];

    }

/*    public function vente_detail_list(string $id)
    {
        $vente = (new Vente())->getVenteById($id);
        if (!$vente){
            return response()->json(["msg"=>"Aucune vente ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        $detail_vente = (new DetailVente())->getDetailVenteByVenteId($id);
        return DetailVenteListResource::collection($detail_vente);

    }*/


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

    }
    public function detail_vente(string $id)
    {
        $vente = Vente::where('id', $id)->first();
        if (!$vente){
            return response()->json(["msg"=>"Aucune vente ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        return new VenteDetailResource($vente);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //return $request->all();

        $vente = (new Vente())->getVenteById($id);
        if (!$vente){
            return response()->json(["msg"=>"Aucune vente ne correspond.", "cls"=>"warning", 'lag'=>'true']);
        }

        /*$order = (new Vente())->placeOrder($vente, $request->all(), auth()->user());

        return $order;*/

        try {
            DB::beginTransaction();
            $order = (new Vente())->placeOrder($vente, $request->all(), auth()->user());
            DB::commit();
            return response()->json(["msg"=>"Vente modifiée avec succès", 'cls'=>'success', 'flag'=>1, 'order_id'=>$order->id]);
        } catch (\Throwable $e){
            info('ORDER_PLACED_FAILED', ['message'=>$e->getMessage(), $e]);

            DB::rollBack();
            return response()->json(["msg"=>$e->getMessage(), 'cls'=>'warning']);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
