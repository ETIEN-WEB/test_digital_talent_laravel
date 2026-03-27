<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class Producteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'organisation_id', 'nom','prenoms',
        'contact', 'village', 'status',
        'created_by'
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    public static function booted() {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public static function generateCode()
    {
        $code = 'PROD-'.random_int(100000, 999999);
        $code_check = self::query()->where(['code' => $code])->count();
        while ($code_check > 0) {
            $code = 'PROD-'.random_int(1000, 9999);
        }

        return $code;
    }

    public function prepareData(array $input, $user)
    {
        return [
            'organisation_id' => htmlspecialchars_decode($input['organisation'] ?? 0),
            'code' => self::generateCode(),
            'nom' => htmlspecialchars_decode($input['nom'] ?? ''),
            'prenoms' => htmlspecialchars_decode($input['prenoms'] ?? ''),
            'village' => htmlspecialchars_decode($input['village'] ?? ''),
            'status' => htmlspecialchars_decode($input['status'] ?? 1),
            'contact' => htmlspecialchars_decode($input['contact'] ?? null),
            'created_by' => htmlspecialchars_decode($user->id  ?? '')
        ];

    }

    public function prepareUpdateData(array $input)
    {
        return [
            'organisation_id' => htmlspecialchars_decode($input['organisation'] ?? 0),
            'nom' => htmlspecialchars_decode($input['nom'] ?? ''),
            'prenoms' => htmlspecialchars_decode($input['prenoms'] ?? ''),
            'village' => htmlspecialchars_decode($input['village'] ?? ''),
            'status' => htmlspecialchars_decode($input['status'] ?? 1),
            'contact' => htmlspecialchars_decode($input['contact'] ?? null)
        ];

    }


    public function getProducteurList(array $input)
    {
        //return Producteur::all();

        $per_page = $input['per_page']??2;

        $select   = explode(',', $input['select']);
        $validColumns = ['id','organisation_id','nom','prenoms','contact','status','village','code','created_at'];

        $invalidColumns = array_diff($select, $validColumns);

        if (!empty($invalidColumns)) {
            // Si des colonnes invalides sont trouvées, retourner une erreur 400
            return [
                'error' => 'Champ(s) éronné(s): '. implode(', ', $invalidColumns),
                'msg' => "Vérifiez l'orthographe des champs",
                'type' => 400
            ];
        }


        $query = self::query();

        if (!empty($input['search'])) {
            $query->where('nom', 'like', '%'.$input['search'].'%');
        }
        $query->select($select);

        if (!empty($input['order_by'])) {
            $query->orderBy($input['order_by'], $input['direction']??'asc');
        }

        $results = $query->get();
        //$new_results = $query->paginate($per_page);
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

        //return $new_results;
        return $paginator;

    }

    public function getProducteurById(string $id)
    {
        return self::query()->find($id);
    }

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }



}
