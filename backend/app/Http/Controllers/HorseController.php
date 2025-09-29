<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HorseController extends Controller
{


    private function getHorses()
    {
        $horsesData = file_get_contents(storage_path('app/horses.txt'));
        return eval('return ' . $horsesData . ';');
    }

    /**
     * Az összes ló listázása rendezéssel
     */
    public function index(Request $request)
    {
        $horses = $this->getHorses();
        $order = $request->query('order');

        // Rendezés az order paraméter alapján
        if ($order) {
            switch ($order) {
                case 'state-asc':
                    usort($horses, function($a, $b) {
                        return strcmp($a['state'], $b['state']);
                    });
                    break;
                case 'state-desc':
                    usort($horses, function($a, $b) {
                        return strcmp($b['state'], $a['state']);
                    });
                    break;
                case 'year-asc':
                    usort($horses, function($a, $b) {
                        return $a['year'] <=> $b['year'];
                    });
                    break;
                case 'year-desc':
                    usort($horses, function($a, $b) {
                        return $b['year'] <=> $a['year'];
                    });
                    break;
            }
        }

        return response()->json([
            'data' => $horses
        ]);
    }

    /**
     * Egy adott ló megjelenítése id alapján
     */
    public function show($id)
    {
        $horses = $this->getHorses();
        
        // Szűrés id alapján
        $filtered = array_filter($horses, function($horse) use ($id) {
            return $horse['id'] == $id;
        });
        
        // Sorszámok újraindexelése
        $filtered = array_values($filtered);
        
        // Ha nem található, 404-et adunk vissza
        if (empty($filtered)) {
            return response()->json([
                'error' => 'Horse not found'
            ], 404);
        }
        
        // Az első (és egyetlen) elem visszaadása
        return response()->json([
            'data' => $filtered[0]
        ]);
    }

    /**
     * Egy adott állam lova state alapján
     */
    public function state($state)
    {
        $horses = $this->getHorses();
        
        // Szűrés state alapján
        $filtered = array_filter($horses, function($horse) use ($state) {
            return $horse['state'] == $state;
        });
        
        // Sorszámok újraindexelése
        $filtered = array_values($filtered);
        
        // Ha nem található, 404-et adunk vissza
        if (empty($filtered)) {
            return response()->json([
                'error' => 'Horse not found for this state'
            ], 404);
        }
        
        // Az első (és egyetlen) elem visszaadása
        return response()->json([
            'data' => $filtered[0]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
