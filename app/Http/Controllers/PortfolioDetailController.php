<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class PortfolioDetailController extends Controller
{
    private const DOCUMENTATION_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];

    public function show(string $type, string $slug): JsonResponse
    {
        abort_unless(in_array($type, ['experience', 'projects'], true), 404);

        $detail = config("portfolio.{$type}.{$slug}");

        abort_unless(is_array($detail), 404);

        $directory = "portfolio-documents/{$type}/{$slug}";
        $documentation = collect(Storage::disk('public')->files($directory))
            ->filter(fn (string $path): bool => in_array(
                strtolower(pathinfo($path, PATHINFO_EXTENSION)),
                self::DOCUMENTATION_EXTENSIONS,
                true,
            ))
            ->sort()
            ->map(fn (string $path): array => [
                'name' => basename($path),
                'url' => Storage::disk('public')->url($path),
            ])
            ->values();

        return response()->json([
            'type' => $type,
            ...$detail,
            'documentation_folder' => "storage/app/public/{$directory}",
            'documentation' => $documentation,
        ]);
    }
}
