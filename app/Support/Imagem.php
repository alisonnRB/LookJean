<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Imagem
{
    /** Regras para qualquer upload. SVG fica de fora porque pode carregar script. */
    public const REGRAS = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000'];

    public static function url(?string $caminho): ?string
    {
        return $caminho ? Storage::disk('public')->url($caminho) : null;
    }

    public static function salvar(UploadedFile $arquivo, string $pasta): string
    {
        // O nome é aleatório e a extensão vem do conteúdo, nunca do nome enviado.
        return $arquivo->store($pasta, 'public');
    }

    public static function apagar(?string $caminho): void
    {
        if ($caminho) {
            Storage::disk('public')->delete($caminho);
        }
    }
}
