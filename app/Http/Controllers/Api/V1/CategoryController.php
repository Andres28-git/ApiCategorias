<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Controller para gestión de categorías.
 * Implementa CRUD completo con búsqueda, filtros, paginación y toggle de estado.
 */
class CategoryController extends Controller
{
    /**
     * Listar categorías con paginación, búsqueda, filtros y ordenamiento.
     *
     * Query params:
     *   - search: buscar por nombre o descripción
     *   - is_active: filtrar por estado (true/false)
     *   - sort_by: campo de ordenamiento (name, created_at, updated_at). Default: created_at
     *   - sort_order: dirección (asc, desc). Default: desc
     *   - per_page: resultados por página (1-100). Default: 15
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Category::query();

        // Búsqueda por nombre o descripción
        if ($request->has('search')) {
            $query->search($request->input('search'));
        }

        // Filtro por estado activo/inactivo
        if ($request->has('is_active')) {
            $query->where('is_active', filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN));
        }

        // Ordenamiento
        $sortBy = in_array($request->input('sort_by'), ['name', 'created_at', 'updated_at', 'id'])
            ? $request->input('sort_by')
            : 'created_at';

        $sortOrder = in_array($request->input('sort_order'), ['asc', 'desc'])
            ? $request->input('sort_order')
            : 'desc';

        $query->orderBy($sortBy, $sortOrder);

        // Paginación
        $perPage = min(max((int) $request->input('per_page', 15), 1), 100);

        return CategoryResource::collection($query->paginate($perPage));
    }

    /**
     * Crear una nueva categoría.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        try {
            $category = Category::create($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Categoría creada exitosamente.',
                'data'    => new CategoryResource($category),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la categoría.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Error interno del servidor.',
            ], 500);
        }
    }

    /**
     * Obtener una categoría por su ID.
     */
    public function show(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => new CategoryResource($category),
        ]);
    }

    /**
     * Actualizar una categoría existente.
     */
    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada.',
            ], 404);
        }

        try {
            $category->update($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Categoría actualizada exitosamente.',
                'data'    => new CategoryResource($category->fresh()),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la categoría.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Error interno del servidor.',
            ], 500);
        }
    }

    /**
     * Eliminar una categoría (soft delete).
     */
    public function destroy(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada.',
            ], 404);
        }

        try {
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Categoría eliminada exitosamente.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la categoría.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Error interno del servidor.',
            ], 500);
        }
    }

    /**
     * Activar o desactivar una categoría.
     */
    public function toggleActive(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada.',
            ], 404);
        }

        try {
            $category->update(['is_active' => !$category->is_active]);

            $status = $category->is_active ? 'activada' : 'desactivada';

            return response()->json([
                'success' => true,
                'message' => "Categoría {$status} exitosamente.",
                'data'    => new CategoryResource($category->fresh()),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar el estado de la categoría.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Error interno del servidor.',
            ], 500);
        }
    }
}
