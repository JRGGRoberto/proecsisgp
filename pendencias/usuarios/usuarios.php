
<?php

<<<<<<< HEAD
use App\Entity\Pendencias;
=======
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

>>>>>>> af7704825ceb3f137c1b4f6ae8e3f065a3a24d11


<<<<<<< HEAD
// Busca todas as pendências do campus
$processosPendentes = Pendencias::getRegistrosCampus($campusUser);
=======
>>>>>>> af7704825ceb3f137c1b4f6ae8e3f065a3a24d11

$usuariosPendentes = [];

foreach ($processosPendentes as $pendencia) {

    $id = $pendencia->id_avaliador;

<<<<<<< HEAD
    // Inicializa o usuário
=======
    //lista os usuários
>>>>>>> af7704825ceb3f137c1b4f6ae8e3f065a3a24d11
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

<<<<<<< HEAD
// Ordena os usuários pelo total de pendências
=======
// total de pendencia por usuario
>>>>>>> af7704825ceb3f137c1b4f6ae8e3f065a3a24d11
$totais = [];
foreach ($usuariosPendentes as $id => $usuario) {
    $totais[$id] = $usuario['projetos'] + $usuario['relatorios'];
}



//ordena
array_multisort($totais, SORT_DESC, $usuariosPendentes);
<<<<<<< HEAD

require __DIR__ . '/includes/listagem_usuarios.php';
=======
require __DIR__ . '/includes/listagem_usuarios.php';
>>>>>>> af7704825ceb3f137c1b4f6ae8e3f065a3a24d11
