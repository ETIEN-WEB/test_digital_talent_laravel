<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DetailVente extends Model
{
    use HasFactory;

    protected $fillable = [
        'vente_id', 'nom', 'prenoms','contact',
        'organisation', 'organisation_id', 'code','village',
        'producteur_id', 'nombre_sac', 'poids_brut','poids_net',
        'tare_sacs', 'montant'
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    public static function booted() {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public function storeOrderDetails(array $order_details, $order)
    {
        //return $order_details;
        if (isset($order_details) && !empty($order_details)){
            foreach ($order_details as $producteur){
                $order_details_data = $this->prepareData($producteur, $order);
                self::query()->create($order_details_data);
            }
        }
    }

    public function prepareData($producteur, $order)
    {

        return [
            'vente_id'=>$order->id,
            'nom'=>$producteur->nom,
            'prenoms'=>$producteur->prenoms,
            'contact'=>$producteur->contact,
            'organisation'=>$producteur->organisation->nom,
            'code'=>$producteur->code,
            'village'=>$producteur->village,
            'organisation_id'=>$producteur->organisation_id,
            'producteur_id'=>$producteur->id,
            'nombre_sac'=>$producteur->nombre_sac,
            'poids_brut'=>$producteur->poids_brut,
            'poids_net'=>$producteur->poids_net,
            'tare_sacs'=>$producteur->tare_sacs,
        ];
    }

    public function getDetailVenteByProducteurIdAndVenteId($producteur_id, $vente_id)
    {
        return self::query()->where( 'producteur_id', $producteur_id)
            ->where('vente_id', $vente_id)
            ->first();
    }

    public function editDetailVente($detail_vente, $producteur, $vent)
    {
        $detail_vente->vente_id = $vent->id;
        $detail_vente->nom = $producteur->nom;
        $detail_vente->prenoms = $producteur->prenoms;
        $detail_vente->contact = $producteur->contact;
        $detail_vente->organisation = $producteur->organisation->nom;
        $detail_vente->code = $producteur->code;
        $detail_vente->village = $producteur->village;
        $detail_vente->organisation_id = $producteur->organisation_id;
        $detail_vente->producteur_id = $producteur->id;

        $detail_vente->save();
    }

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function getDetailVenteByVenteId(string $id)
    {
        return self::query()->where('vente_id', $id)->get();
    }

    public function organistn()
    {
        return $this->belongsTo(Organisation::class);
    }







}
