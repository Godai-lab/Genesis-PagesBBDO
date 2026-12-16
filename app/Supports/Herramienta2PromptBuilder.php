<?php

namespace App\Supports;

class Herramienta2PromptBuilder
{
    public static function developer(string $name): string
    {
        $path = resource_path("prompts/herramienta2/{$name}_developer.txt");

        if (!is_file($path)) {
            throw new \RuntimeException("Prompt developer no encontrado: {$name}");
        }

        return trim((string) file_get_contents($path));
    }

    public static function creatividadInput(string $tipoCampania, string $objective, string $genesis, string $brief): array
    {
        $user = "Genera las mejores propuestas creativas para una campaña de: {$tipoCampania}. Las propuestas deben considerar este objetivo cuantificable: {$objective}, el concepto creativo a considerar es: {$genesis}. Los datos de marca a considerar para hacer las mejores propuestas son: {$brief}";

        return self::messages(self::developer('creatividad'), $user);
    }

    public static function estrategiaInput(string $tipoCampania, string $country, string $objective, string $brief, string $genesis): array
    {
        $user = <<<EOT
Genera la mejor estrategia digital para una campaña de: {$tipoCampania}

Para el país: {$country}

La estrategia debe considerar este objetivo cuantificable: {$objective}

Los datos del brief son: {$brief}

El concepto creativo a considerar es: {$genesis}
EOT;

        return self::messages(self::developer('estrategia'), $user);
    }

    public static function ideasContenidoInput(
        string $tipoCampania,
        string $objective,
        string $genesis,
        string $brief,
        string $creatividad,
        string $estrategia
    ): array {
        $user = <<<EOT
Genera las mejores 50 Ideas de contenido respetando el brief, la estrategia digital, las plataformas seleccionadas y el concepto creativo.

Brief:
{$brief}

Las propuestas deben considerar este objetivo cuantificable:
{$objective}

Bajo este concepto creativo y lineamientos:
{$genesis}

Para una campaña de:
{$tipoCampania}

La bajada de estrategia es:
{$estrategia}

La bajada de creatividad es:
{$creatividad}
EOT;

        return self::messages(self::developer('ideas'), $user);
    }

    public static function validarConceptoInput(
        string $concepto,
        string $marca,
        string $categoria,
        string $pais,
        string $periodo
    ): array {
        $user = <<<EOT
Ayúdame validando mi concepto creativo: {$concepto}

Marca: {$marca}
Categoría: {$categoria}
País: {$pais}
Periodo: {$periodo}
EOT;

        return self::messages(self::developer('validar_concepto'), $user);
    }

    public static function mejorarConceptoInput(string $creatividad, string $conceptoValidado): array
    {
        $user = <<<EOT
Tarea: Mejora ÚNICAMENTE el **Concepto** usando el validador. Mantén idénticos Contexto, Problema y Solución. Entrega en el formato solicitado y sin texto adicional.
Parámetro: modo = "sincronizado_min"

**Creatividad:**
{$creatividad}

**Validador de concepto:**
{$conceptoValidado}
EOT;

        return self::messages(self::developer('mejorar_concepto'), $user);
    }

    private static function messages(string $developer, string $user): array
    {
        return [
            [
                'role' => 'developer',
                'content' => $developer,
            ],
            [
                'role' => 'user',
                'content' => $user,
            ],
        ];
    }
}
