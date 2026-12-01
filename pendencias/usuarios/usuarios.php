<?php

use App\Entity\Pendencias;

$campusUser = $user['ca_nome'];

// Busca todas as pendências do campus
$processosPendentes = Pendencias::getRegistrosCampus($campusUser);

$usuariosPendentes = [];

foreach ($processosPendentes as $pendencia) {

    $id = $pendencia->id_avaliador;

    // Inicializa o usuário
    if (!isset($usuariosPendentes[$id])) {
        $usuariosPendentes[$id] = [
            'id' => $id,
            'nome' => $pendencia->responsavel_nome,
            'email' => $pendencia->responsavel_email,
            'funcao' => $pendencia->responsavel_funcao,
            'projetos' => 0,
            'relatorios' => 0,
            'lista_propostas' => [],
            'lista_relatorios' => []
        ];
    }

    // Separa as pendências por tipo de processo
    if ($pendencia->processo === 'proposta') {
        $usuariosPendentes[$id]['projetos']++;
        $usuariosPendentes[$id]['lista_propostas'][] = $pendencia;
    }

    if ($pendencia->processo === 'relatorio') {
        $usuariosPendentes[$id]['relatorios']++;
        $usuariosPendentes[$id]['lista_relatorios'][] = $pendencia;
    }
}

// Ordena os usuários pelo total de pendências
$totais = [];

foreach ($usuariosPendentes as $id => $usuario) {
    $totais[$id] = $usuario['projetos'] + $usuario['relatorios'];
}

array_multisort($totais, SORT_DESC, $usuariosPendentes);

require __DIR__ . '/includes/listagem_usuarios.php';