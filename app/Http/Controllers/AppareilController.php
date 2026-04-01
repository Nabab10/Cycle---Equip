<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appareil;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AppareilsExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AppareilController extends Controller
{

    public function index(Request $request)
    {
        $user = auth()->user(); // ✅ DÉFINI AVANT

        $query = Appareil::with('societe')
            ->visibleByUser($user)
            ->actif(); // ✅ scope propre

        // 🔎 Recherche
        if ($search = $request->get('search')) {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(marque) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(numero_serie) LIKE ?', ["%{$search}%"]);
            });
        }

        // 📌 Filtre société
        if ($societe = $request->get('societe')) {
            switch ($societe) {
                case 'delcom':
                    $query->whereHas('societe', fn($q) =>
                        $q->whereRaw('UPPER(nom) = ?', ['DELCOM GROUP'])
                    );
                    break;

                case 'urphoran':
                    $query->whereHas('societe', fn($q) =>
                        $q->whereRaw('UPPER(nom) = ?', ['URPHORAN'])
                    );
                    break;

                case 'autres':
                    $query->whereHas('societe', fn($q) =>
                        $q->whereNotIn('nom', ['DELCOM GROUP', 'URPHORAN'])
                    );
                    break;
            }
        }

        $appareils = $query->orderBy('created_at', 'desc')->get();

        return view('pages.home', compact('appareils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'marque' => 'nullable|string',
            'type' => 'nullable|string',
            'numero_serie' => 'nullable|string',
            'date' => 'nullable|string',
        ], [
            'nom.required' => 'Le nom de l’appareil est obligatoire.',
        ], [], 'appareilErrors');

        $user = Auth::user();
        $societe = $user->getSociete();

        if (!$societe) {
            return back()->withErrors(['Aucune société associée'], 'appareilErrors');
        }

        Appareil::create([
            'nom' => $request->nom,
            'marque' => $request->marque,
            'type' => $request->type,
            'numero_serie' => $request->numero_serie,
            'date' => $request->date,
            'societe_id' => $societe->id,
            'statut' => 1 // ✅ propre
        ]);

        return back()->with('success', 'Appareil ajouté avec succès');
    }

    public function update(Request $request, Appareil $appareil)
    {
        $request->validate([
            'nom' => 'required|string',
            'marque' => 'nullable|string',
            'type' => 'nullable|string',
            'numero_serie' => 'nullable|string',
            'date' => 'nullable|string',
        ]);

        $appareil->update([
            'nom' => $request->nom,
            'marque' => $request->marque,
            'type' => $request->type,
            'numero_serie' => $request->numero_serie,
            'date' => $request->date,
        ]);

        return back()->with('success', 'Appareil modifié');
    }

    public function destroy(Appareil $appareil)
    {
        $appareil->update([
            'statut' => 0
        ]);

        return back()->with('success', 'Appareil supprimé');
    }

    public function search(Request $request)
    {
        try {
            $search = trim($request->get('search', ''));
            $user = auth()->user();

            $appareils = Appareil::with('societe')
                ->visibleByUser($user)
                ->actif()
                ->when($search !== '', function ($q) use ($search) {

                    $search = strtolower($search);

                    $q->where(function ($sub) use ($search) {
                        $sub->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(marque) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(numero_serie) LIKE ?', ["%{$search}%"]);
                    });

                })
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($appareils);

        } catch (\Throwable $e) {

            \Log::error('Erreur recherche appareils', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Une erreur est survenue lors de la recherche.'
            ], 500);
        }
    }

    public function show(Appareil $appareil)
    {
        return response()->json($appareil);
    }

    public function export(Request $request)
    {
        $format = $request->format;
        $user = auth()->user();

        $query = Appareil::with('societe')
            ->visibleByUser($user)
            ->actif();

        if ($search = $request->get('search')) {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(marque) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(numero_serie) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($societe = $request->get('societe')) {
            switch ($societe) {
                case 'delcom':
                    $query->whereHas('societe', fn($q) =>
                        $q->whereRaw('UPPER(nom) = ?', ['DELCOM GROUP'])
                    );
                    break;

                case 'urphoran':
                    $query->whereHas('societe', fn($q) =>
                        $q->whereRaw('UPPER(nom) = ?', ['URPHORAN'])
                    );
                    break;

                case 'autres':
                    $query->whereHas('societe', fn($q) =>
                        $q->whereNotIn('nom', ['DELCOM GROUP', 'URPHORAN'])
                    );
                    break;
            }
        }

        $appareils = $query->orderBy('created_at', 'desc')->get();

        if ($format === 'excel') {
            return Excel::download(new AppareilsExport($appareils), 'appareils.xlsx');
        }

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.appareils_pdf', compact('appareils'));
            return $pdf->download('appareils.pdf');
        }

        return back()->with('error', 'Format invalide');
    }
}