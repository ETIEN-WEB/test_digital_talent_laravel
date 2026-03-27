<?php

namespace App\Manager;


use App\Models\DetailVente;
use App\Models\Producteur;
use App\Models\Vente;
use Carbon\Carbon;

class OrderManager{

    private const ORDER_PREFIX = 'VT';

    public static function generateOrderNumber()
    {
        $code = self::ORDER_PREFIX.Carbon::now()->format('dmy').random_int(1000, 9999);
        $code_check = Vente::where(['order_number' => $code])->count();
        while ($code_check > 0) {
            $code = self::ORDER_PREFIX.Carbon::now()->format('dmy').random_int(1000, 9999);
        }
        return $code;
    }

    public static function handle_order_data($vent, array $input)
    {
        $nombre_sac = 0;
        $poids_brut = 0;
        $poids_net = 0;
        $tare_sacs = 0;
        $items = 0;
        $order_details = [];
        $detail_vente_to_edit = [];

        $old_order_details_id_to_use = [];


        if (isset($input['carts'])){
            foreach ($input['carts'] as $key => $cart){
                $producteur = (new Producteur())->getProducteurById($key);

                if ($vent != null){
                    $detail_vente = (new DetailVente())->getDetailVenteByProducteurIdAndVenteId($cart['id'], $vent->id);
                }

                //return $producteur;
                if ($producteur){

                    $nombre_sac += $cart['nombre_sac'];
                    $poids_brut += $cart['poids_brut'];
                    $poids_net += $cart['poids_net'];
                    $tare_sacs += $cart['tare_sacs'];
                    $items ++;

                    if ($vent != null && $detail_vente) {
                        $old_order_details_id_to_use[] = $detail_vente->id;
                        $detail_vente->nombre_sac = $cart['nombre_sac'];
                        $detail_vente->poids_brut = $cart['poids_brut'];
                        $detail_vente->poids_net = $cart['poids_net'];
                        $detail_vente->tare_sacs = $cart['tare_sacs'];
                        $detail_vente_to_edit[] = $detail_vente;
                        (new DetailVente())->editDetailVente($detail_vente, $producteur, $vent);
                    } else {

                    $producteur->nombre_sac = $cart['nombre_sac'];
                    $producteur->poids_brut = $cart['poids_brut'];
                    $producteur->poids_net = $cart['poids_net'];
                    $producteur->tare_sacs = $cart['tare_sacs'];

                    $order_details[] = $producteur;
                    }
                }else{
                    info('PRODUCT_STOCK_OUT', ['producteur'  => $producteur, 'cart'  => $cart ]);
                    return ["error_description"=> "Erreur sur un producteur"];
                    break;
                }
            }
        }

        // SUPPRESION DES DETAILS VENTE RETIRER PAR L'USER LORS DE LA MODIFICATION
        if ($vent != null){
            $etail_vente_ids = DetailVente::where('vente_id', $vent->id)->pluck('id')->toArray();
            if (isset($etail_vente_ids) && !empty($etail_vente_ids)){
                $etail_vente_ids_to_delete = array_diff($etail_vente_ids, $old_order_details_id_to_use);

                if (isset($etail_vente_ids_to_delete) && !empty($etail_vente_ids_to_delete)){
                    foreach ($etail_vente_ids_to_delete as $id_to_delete){
                        $to_delete = DetailVente::where('id', $id_to_delete)->first();
                        if ($to_delete){
                            $to_delete->delete();
                        }
                    }
                }
            }
        }

        //return $order_details;
        /*return [
            'etail_vente_ids_to_delete' => $etail_vente_ids_to_delete,
            'etail_vente_ids' => $etail_vente_ids,
            'old_order_details_id_to_use' => $old_order_details_id_to_use,
        ];*/
        return [
            'nombre_sac'=>$nombre_sac,
            'poids_brut'=>$poids_brut,
            'poids_net'=>$poids_net,
            'tare_sacs'=>$tare_sacs,
            'items'=>$items,
            'order_details'=>$order_details,
        ];
    }


}
