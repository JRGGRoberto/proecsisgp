
<?php

use App\Entity\Ca_Ce_Co;
use App\Entity\Pendencias;

//pega todas as pendÊncias do campus = prop e rel
$idColegiado = $_GET['colegiado'] ?? '';

$colegiados = Ca_Ce_Co::getColegiadosByCampus($campusUser);

if ($idColegiado === 'agentes') {
    $processosPendentes = Pendencias::getRegistrosAgentes($campusUser);
} elseif (!empty($idColegiado)) {
    $processosPendentes = Pendencias::getRegistrosByColegiado(
        $campusUser,
        $idColegiado
    );
} else {
    $processosPendentes = Pendencias::getRegistrosCampus($campusUser);
}

$mensagemNotificacao = $_SESSION['mensagemNotificacao'] ?? null;
unset($_SESSION['mensagemNotificacao']);




$usuariosPendentes = [];

foreach ($processosPendentes as $pendencia) {

    $id = $pendencia->id_avaliador;

    //lista os usuários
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

// total de pendencia por usuario
$totais = [];
foreach ($usuariosPendentes as $id => $usuario) {
    $totais[$id] = $usuario['projetos'] + $usuario['relatorios'];
}



//ordena
array_multisort($totais, SORT_DESC, $usuariosPendentes);
require __DIR__ . '/includes/listagem_usuarios.php';
