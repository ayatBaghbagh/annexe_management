<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Dictionnaire;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DictionnaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $dictionnaires = Dictionnaire::all();
            
            return response()->json([
                'success' => true,
                'data' => $dictionnaires,
                'message' => 'Dictionnaires récupérés avec succès'
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des dictionnaires',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|unique:dictionnaires,code',
                'signification' => 'required|string',
                'type' => 'required|string|in:abreviation,annexe,arrondissement'
            ]);

            $dictionnaire = Dictionnaire::create($validated);

            return response()->json([
                'success' => true,
                'data' => $dictionnaire,
                'message' => 'Dictionnaire créé avec succès'
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du dictionnaire',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $dictionnaire = Dictionnaire::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $dictionnaire,
                'message' => 'Dictionnaire trouvé'
            ], 200);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dictionnaire non trouvé'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du dictionnaire',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $dictionnaire = Dictionnaire::findOrFail($id);
            
            $validated = $request->validate([
                'code' => 'sometimes|required|string|unique:dictionnaires,code,' . $id,
                'signification' => 'sometimes|required|string',
                'type' => 'sometimes|required|string|in:abreviation,annexe,arrondissement'
            ]);

            $dictionnaire->update($validated);

            return response()->json([
                'success' => true,
                'data' => $dictionnaire->fresh(),
                'message' => 'Dictionnaire mis à jour avec succès'
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dictionnaire non trouvé'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du dictionnaire',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $dictionnaire = Dictionnaire::findOrFail($id);
            $dictionnaire->delete();

            return response()->json([
                'success' => true,
                'message' => 'Dictionnaire supprimé avec succès'
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dictionnaire non trouvé'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du dictionnaire',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get dictionnaires by type
     */
    public function getByType(string $type): JsonResponse
    {
        try {
            $validTypes = ['abreviation', 'annexe', 'arrondissement'];
            
            if (!in_array($type, $validTypes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Type invalide. Types valides: ' . implode(', ', $validTypes)
                ], 400);
            }

            $dictionnaires = Dictionnaire::where('type', $type)->get();

            return response()->json([
                'success' => true,
                'data' => $dictionnaires,
                'message' => "Dictionnaires de type '$type' récupérés avec succès"
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des dictionnaires par type',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}