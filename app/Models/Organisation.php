<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Organisation extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    protected $fillable = [
        'nom', 'contact', 'email'
    ];

    public $incrementing = false;

    public static function booted() {
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public function prepareData(array $input)
    {
        $organisation['libelle'] = htmlspecialchars_decode($input['libelle'] ?? null);
        return $organisation;
    }

    public function getCategorieList(array $input)
    {
        $per_page = $input['per_page']??2;
        $limit = $input['limit']??'';
        $skip  = $input['skip']??'';
        $select   = explode(',', $input['select']);
        $validColumns = ['id','libelle','created_at'];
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
            $query->where('libelle', 'like', '%'.$input['search'].'%');
        }
        $query->select($select);

        if (!empty($input['order_by'])) {
            $query->orderBy($input['order_by'], $input['direction']??'asc');
        }

        if (!empty($skip)){
            //return 'ici';
            $query->skip($skip);
        }
        if (!empty($limit)){

            $query->limit($limit);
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


    public function getCategorieById(string $id)
    {
        return self::query()->find($id);
    }

    public function getOrganisationListForForm()
    {
        return self::query()->select('id','nom','contact')->get();
    }





}
