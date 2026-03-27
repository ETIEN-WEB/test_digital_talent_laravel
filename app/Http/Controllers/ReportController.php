<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Producteur;
use App\Models\Vente;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    //
    public function index()
    {
        //dd('idis');
        //CREE LA SEMAINE
        $now = Carbon::now();
        $debutdesemaine = Carbon::now()->startOfWeek();//debut semaine
        $lundi = $debutdesemaine->format("Y-m-d");
        $dimanche = $debutdesemaine->next(Carbon::SUNDAY)->format("Y-m-d");//fin semaine
        $aujourdhui = Carbon::today();
        $hier = Carbon::yesterday();

        //MOIS PASSE
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $startOfLastMonth = $startOfLastMonth->format("Y-m-d");
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();
        $endOfLastMonth = $endOfLastMonth->format("Y-m-d");

        // SEMAINE PASSEE
        $startOfLastWeek = Carbon::now()->subWeek()->startOfWeek(); // Début de la semaine passée (lundi)
        $endOfLastWeek = Carbon::now()->subWeek()->endOfWeek();     // Fin de la semaine passée (dimanche)

        // Définir les bornes de l'année passée
        $startOfLastYear = Carbon::now()->subYear()->startOfYear(); // Début de l'année passée
        $endOfLastYear = Carbon::now()->subYear()->endOfYear();     // Fin de l'année passée




        $vente_to_day = Vente::whereDate('created_at', $aujourdhui)->get();
        $data['vente_to_day'] = $vente_to_day->count();
        $data['vente_to_day_poids_net'] = $vente_to_day->sum('poids_net');

        $ventehier = Vente::whereDate('created_at', $hier)->get();
        $data['ventehier'] = $ventehier->count();
        $data['ventehier_poids_net'] = $ventehier->sum('poids_net');

        $ventesemaine = Vente::whereDate('created_at', '>=', $lundi)->whereDate('created_at', '<=', $dimanche)->get();
        $data['ventesemaine'] = $ventesemaine->count();
        $data['ventesemaine_poids_net'] = $ventesemaine->sum('poids_net');

        $venteSemainePasse = Vente::whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])->get();
        $data['venteSemainePasse'] = $venteSemainePasse->count();
        $data['venteSemainePasse_poids_net'] = $venteSemainePasse->sum('poids_net');

        $ventemois = Vente::whereDate('created_at', '>=', date("Y-m-01"))
            ->whereDate('created_at', '<=', date("Y-m-t"))->get();
        $data['ventemois'] = $ventemois->count();
        $data['ventemois_poids_net'] = $ventemois->sum('poids_net');

        $venteMoisPasse = Vente::whereDate('created_at', '>=', $startOfLastMonth)->whereDate('created_at', '<=', $endOfLastMonth)->get();
        $data['venteMoisPasse'] = $venteMoisPasse->count();
        $data['venteMoisPasse_poids_net'] = $venteMoisPasse->sum('poids_net');

        $venteannee = Vente::whereYear('created_at', date('Y'))->get();
        $data['venteannee'] = $venteannee->count();
        $data['venteannee_poids_net'] = $venteannee->sum('poids_net');

        $venteAnneePasse = Vente::whereBetween('created_at', [$startOfLastYear, $endOfLastYear])->get();
        $data['venteAnneePasse'] = $venteAnneePasse->count();
        $data['venteAnneePasse_poids_net'] = $venteAnneePasse->sum('poids_net');

        $data['all_produteur'] = Producteur::count();
        $data['produteur_actif'] = Producteur::where('status', '=', 1)->count();
        $data['produteur_inactif'] = Producteur::where('status', '=', 0)->count();
        $data['all_client'] = Client::count();

        return response()->json($data);
    }

    public function generatePDF()
    {
        $users = Producteur::get();
        $data = [
            'title' => 'Welcome to ItSolutionStuff.com',
            'date' => date('m/d/Y'),
            'users' => $users
        ];

        $pdf = PDF::loadView('myPDF', $data);

        return $pdf->download('itsolutionstuff.pdf');

    }


}
