<?php

namespace App\Http\Controllers;

use App\Models\Jogos;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JogosController extends Controller
{
    public function iniciarJogo()
    {
        $palavras = config('palavras.palavras');

        $palavraSecreta = $palavras[array_rand($palavras)];

        $jogo = Jogos::create([
            'id_jogo' => (string) Str::uuid(),
            'palavra_secreta' => mb_strtolower($palavraSecreta, 'UTF-8'),
            'tamanho_palavra' => 5,
            'tentativas_maximas' => 6,
            'tentativas_realizadas' => 0,
            'encerrado' => false,
            'venceu' => false,
        ]);

        return response()->json([
            'idJogo' => $jogo->id_jogo,
            'tamanhoPalavra' => $jogo->tamanho_palavra,
            'tentativasMaximas' => $jogo->tentativas_maximas,
        ], 200);
    }

    public function validarTentativa(Request $request)
    {
        $data = $request->validate(
            [
                'idJogo' => 'required|string',
                'palavra' => 'required|string|size:5',
            ],
            [
                'idJogo.required' => 'O identificador do jogo é obrigatório.',
                'idJogo.string' => 'O identificador do jogo deve ser um texto.',
                'palavra.required' => 'A palavra é obrigatória.',
                'palavra.string' => 'A palavra deve ser um texto.',
                'palavra.size' => 'A palavra informada deve possuir 5 letras.',
            ]
        );

        $jogo = Jogos::where('id_jogo', $data['idJogo'])->first();

        if (! $jogo) {
            return response()->json([
                'message' => 'Jogo não encontrado.'
            ], 404);
        }

        if ($jogo->encerrado) {
            return response()->json([
                'message' => 'Este jogo já foi encerrado.'
            ], 400);
        }

        $palavraTentativaOriginal = mb_strtolower($data['palavra'], 'UTF-8');
        $palavraSecretaOriginal = mb_strtolower($jogo->palavra_secreta, 'UTF-8');

        $palavraTentativaNormalizada = $this->normalizarPalavra($palavraTentativaOriginal);
        $palavraSecretaNormalizada = $this->normalizarPalavra($palavraSecretaOriginal);

        $palavras = config('palavras.palavras');

        $palavraValida = collect($palavras)->contains(function ($palavraDicionario) use ($palavraTentativaNormalizada) {
            return $this->normalizarPalavra($palavraDicionario) === $palavraTentativaNormalizada;
        });

        if (! $palavraValida) {
            return response()->json([
                'message' => 'A palavra informada é inválida.',
                'resultado' => [],
                'venceu' => false,
                'tentativasRestantes' => $jogo->tentativas_maximas - $jogo->tentativas_realizadas,
                'palavraValida' => false,
            ], 400);
        }

        $resultado = $this->compararPalavras($palavraTentativaOriginal, $palavraSecretaOriginal);

        $jogo->tentativas_realizadas += 1;

        $venceu = $palavraTentativaNormalizada === $palavraSecretaNormalizada;
        $tentativasRestantes = $jogo->tentativas_maximas - $jogo->tentativas_realizadas;

        if ($venceu) {
            $jogo->venceu = true;
            $jogo->encerrado = true;
        } elseif ($tentativasRestantes <= 0) {
            $jogo->encerrado = true;
        }

        $jogo->save();

        return response()->json([
            'resultado' => $resultado,
            'venceu' => $venceu,
            'tentativasRestantes' => $tentativasRestantes,
            'palavraValida' => true,
        ], 200);
    }

    private function compararPalavras(string $tentativa, string $secreta): array
    {
        $tentativaNormalizada = $this->normalizarPalavra($tentativa);
        $secretaNormalizada = $this->normalizarPalavra($secreta);

        $resultado = [];
        $letrasSecretas = mb_str_split($secretaNormalizada);
        $letrasTentativa = mb_str_split($tentativaNormalizada);
        $letrasOriginais = mb_str_split($tentativa);

        $usadas = array_fill(0, count($letrasSecretas), false);

        for ($i = 0; $i < 5; $i++) {
            if ($letrasTentativa[$i] === $letrasSecretas[$i]) {
                $resultado[$i] = [
                    'letra' => $letrasOriginais[$i],
                    'status' => 'correta',
                ];
                $usadas[$i] = true;
            }
        }

        for ($i = 0; $i < 5; $i++) {
            if (isset($resultado[$i])) {
                continue;
            }

            $status = 'ausente';

            for ($j = 0; $j < 5; $j++) {
                if (! $usadas[$j] && $letrasTentativa[$i] === $letrasSecretas[$j]) {
                    $status = 'presente';
                    $usadas[$j] = true;
                    break;
                }
            }

            $resultado[$i] = [
                'letra' => $letrasOriginais[$i],
                'status' => $status,
            ];
        }

        ksort($resultado);

        return array_values($resultado);
    }

    private function normalizarPalavra(string $palavra): string
    {
        $palavra = mb_strtolower($palavra, 'UTF-8');

        $substituicoes = [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ];

        return strtr($palavra, $substituicoes);
    }
}
