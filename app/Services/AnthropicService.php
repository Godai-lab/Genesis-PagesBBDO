<?php

namespace App\Services;

class AnthropicService
{
    public static function TextGeneration($text, $model="claude-3-5-sonnet-20240620", $temperature=1.0, $system_prompt = null, $effort = 'medium')
    {
        try {
            $url = "https://api.anthropic.com/v1/messages";

            $data = [
                "model" => $model,
                "max_tokens" => 8192,
                "messages" => [
                    [
                        "role" => "user",
                        "content" => $text
                    ]
                ],
            ];

            // Sonnet 5 / 5.5 rechazan temperature, top_p y top_k (400).
            // En su lugar usan output_config.effort (low|medium|high|xhigh|max).
            if (self::modelRejectsSamplingParams($model)) {
                $data['output_config'] = [
                    'effort' => $effort,
                ];
            } else {
                $data['temperature'] = $temperature;
            }

            if ($system_prompt) {
                $data['system'] = $system_prompt;
            }

            $data_string = json_encode($data);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'x-api-key: '.env('ANTHROPIC_API_KEY'),
                'anthropic-version: 2023-06-01'
            ));
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);

            $response_data = json_decode($response, true);
            curl_close($ch);
            if(!isset($response_data['error'])){
                if (isset($response_data['content'])) {
                    $choices = $response_data['content'][0]['text'];
                    $result = array('data' => $choices);
                    // Agregar usage si existe
                    if (isset($response_data['usage'])) {
                        $result['usage'] = $response_data['usage'];
                    }
                    return $result;
                }else{
                    return array('error' => $response_data);
                    // throw new HttpException(400, $response_data);
                }
            }else{
                return array('error' => $response_data['error']['message']);
                // throw new HttpException(400, $response_data['error']['message']);
            }
        }catch (\Exception $e) {
            return array('error' => $e->getMessage());
            // throw new HttpException(400, $e->getMessage());
        }
    }

    /**
     * Modelos Claude que rechazan sampling params (temperature, top_p, top_k).
     */
    private static function modelRejectsSamplingParams(string $model): bool
    {
        $modelsWithoutSampling = [
            'claude-sonnet-5',
            'claude-sonnet-5-5',
        ];

        return in_array($model, $modelsWithoutSampling, true);
    }
}
