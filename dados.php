<?php
$dados = [];

if (file_exists('dados.txt')) {
    $linhas = file('dados.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        $campos = explode('|', $linha);
        $registro = [];
        foreach ($campos as $index => $campo) {
            $campo = trim($campo);
            if ($index === 0) {
                $registro['DataHora'] = $campo;
            } else {
                $partes = explode(':', $campo, 2);
                if (count($partes) == 2) {
                    $chave = trim($partes[0]);
                    $valor = trim($partes[1]);
                    $registro[$chave] = $valor;
                }
            }
        }
        $dados[] = $registro;
    }
}

// Filtro
if (!empty($_GET['busca'])) {
    $busca = strtolower($_GET['busca']);
    $dados = array_filter($dados, function($d) use ($busca) {
        return (isset($d['Titularidade']) && strpos(strtolower($d['Titularidade']), $busca) !== false) ||
               (isset($d['CPF']) && strpos(strtolower($d['CPF']), $busca) !== false);
    });
}

$total = count($dados);
$ultimo = $total > 0 ? $dados[array_key_last($dados)]['DataHora'] : null;

// Retorna JSON
header('Content-Type: application/json');
echo json_encode([
    "total" => $total,
    "ultimo" => $ultimo,
    "registros" => array_values($dados)
], JSON_UNESCAPED_UNICODE);
