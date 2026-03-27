<?php

namespace App\Models;

use App\Manager\OrderManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class Vente extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id','order_number', 'numero_connaissement', 'immatriculation','nombre_sac',
        'poids_brut', 'poids_net', 'tare_sacs','montant','items',
        'prix_unitaire', 'status', 'created_by','updated_by'
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    public static function booted() {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public const STATUS_PENDING = 1;
    public const STATUS_PROCESSED = 2;
    public const STATUS_COMPLETED = 3;

    public function placeOrder($vent, array $input, $auth)
    {
        $order_data = $this->prepareData($vent, $input, $auth);
        if (isset($order_data['error_description'])){
            return $order_data;
        }

        //return $order_data;

        if ($vent != null){
            $vent->update($order_data['order_data']);
            $order = $vent;
        } else {
            $order = self::query()->create($order_data['order_data']);
        }

        if (isset($order_data['order_details']) && !empty($order_data['order_details'])){
            (new DetailVente())->storeOrderDetails($order_data['order_details'], $order);
        }

        return $order;
    }

    private function prepareData($vent, array $input, $auth)
    {
        //return $input;
        $order_poids = OrderManager::handle_order_data($vent, $input);
        //return $order_poids;

        if (isset($order_poids['error_description'])){
            return $order_poids;
        }else{
            $order_data = [
                'client_id'=>$input['order_summary']['customer_id'],
                'created_by' => ( $vent != null ? $vent->created_by : $auth->id),
                'updated_by' => ( $vent != null ? $auth->id : ''),
                'order_number'=> $vent != null ? $vent->order_number : OrderManager::generateOrderNumber(),

                'numero_connaissement'=> $input['order_summary']['numero_connaissement'],
                'immatriculation'=> $input['order_summary']['immatriculation'],
                'items'=> $order_poids['items'],

                'nombre_sac'=> $order_poids['nombre_sac'],
                'poids_brut'=> $order_poids['poids_brut'],
                'poids_net'=> $order_poids['poids_net'],
                'tare_sacs'=>$order_poids['tare_sacs'],

                'status'=> self::STATUS_COMPLETED,

            ];
            return ['order_data' => $order_data, 'order_details'=>$order_poids['order_details']];
        }
    }

    public function getVenteList(array $input)
    {
        //return Producteur::all();

        $per_page = $input['per_page']??2;

        $query = self::query();
        $query->with(
            [
                'client:id,name,contact'
            ]
        );

        if (!empty($input['search'])) {
            $query->where('order_number', 'like', '%'.$input['search'].'%');
                //->orWhere('sku', 'like', '%'.$input['search'].'%');
        }

        if (!empty($input['order_by'])) {
            $query->orderBy($input['order_by'], $input['direction']??'asc');
        }

        $results = $query->get();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        // Define how many items you want per page
        $perPage = $per_page;
        // Slice the collection to get the items to display in the current page
        $currentPageItems = $results->slice(($currentPage - 1) * $perPage, $perPage)->all();

        // Create the paginator
        $paginator = new LengthAwarePaginator(
            $currentPageItems, // Only the items for the current page
            $results->count(),   // Total number of items in the collection
            $perPage,          // Number of items per page
            $currentPage,      // Current page
            ['path' => LengthAwarePaginator::resolveCurrentPath()] // URL path
        );

        return $paginator;
    }

    public function getVenteById(string $id)
    {
        return self::query()->find($id);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class);
    }

    public function detail_vente()
    {
        return $this->hasMany(DetailVente::class);
    }




}
