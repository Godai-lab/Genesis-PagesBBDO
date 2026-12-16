<?php

namespace App\Supports;

class InlinePrompt
{
    public static function developer(string $relativeName): string
    {
        $path = resource_path("prompts/{$relativeName}_developer.txt");

        if (!is_file($path)) {
            throw new \RuntimeException("Prompt developer no encontrado: {$relativeName}");
        }

        return trim((string) file_get_contents($path));
    }

    public static function messages(string $developer, string $user): array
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

    public static function investigacionInput(string $country, string $brand, string $instruccion): array
    {
        $user = <<<EOT
Conduct a comprehensive advertising and marketing research report on the brand "{$brand}," operating in "{$country}," addressing the following user request: "{$instruccion}." The report should be professionally structured, detailed, and easy to navigate, containing updated and relevant data. The deliverable should include:

- Executive Summary
- Background and Market Context
- Brand Analysis (current market positioning, advertising strategies, and competitive landscape)
- Key Insights and Recommendations directly responding to the user's specific instruction

Ensure the report meets professional advertising research standards similar to those produced by leading agencies such as Kantar.

Your response must be formatted **strictly in Markdown** using the following rules:

1. Use `#` for main titles.
2. Use `##` for subtitles.
3. Use standard paragraph text for regular content (no extra formatting unless necessary).
4. Use **numbered lists** where needed for structured points.
5. Do **not** include any HTML tags or code formatting.
6. The response must be clear, clean, and easy to parse using Markdown renderers (GitHub, Notion, PDF converters, etc.)
7. All sections must be written in **Spanish** in a professional, research-oriented tone.
EOT;

        return self::messages(self::developer('herramienta2/investigacion'), $user);
    }

    public static function asistenteCreativoInput(string $asistenteCreativoPrompt, string $fileGenerated): array
    {
        $user = <<<EOT
{$asistenteCreativoPrompt}

{$fileGenerated}
EOT;

        return self::messages(self::developer('herramienta2/asistente_creativo'), $user);
    }

    public static function asistenteSocialMediaInput(string $asistenteSocialMediaPrompt, string $fileGenerated): array
    {
        $user = <<<EOT
Genera las mejores propuestas para: {$asistenteSocialMediaPrompt}
Con esta información como lineamiento: 

{$fileGenerated}
EOT;

        return self::messages(self::developer('herramienta2/asistente_social_media'), $user);
    }

    public static function promptGeneratorInput(string $userInput): array
    {
        $user = <<<EOT
El usuario necesita que le ayudes con esto:
{$userInput}
EOT;

        return self::messages(self::developer('herramienta2/prompt_generator'), $user);
    }
}
