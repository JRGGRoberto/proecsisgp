<?php

function getEstadoProjeto($estado, $userCargo = null)
{
    switch ($estado) {
        case 0:
            return [
                'badge' => '<span class="badge badge-info">Não submetido</span>',
                'nome' => 'Não submetido',
            ];

        case 1:
            return [
                'badge' => '<span class="badge badge-warning">Em avaliação</span>',
                'nome' => 'Em avaliação',
            ];

        case 2:
            return [
                'badge' => '<span class="badge badge-secondary">Não iniciado</span>',
                'nome' => 'Não iniciado',
            ];

        case 3:
            return [
                'badge' => '<span class="badge badge-primary">Em execução</span>',
                'nome' => 'Em execução',
            ];
        case 4:
            return [
                'badge' => '<span class="badge badge-info">Aguardando relatório final</span>',
                'nome' => 'Aguardando relatório final',
            ];

        case 41:
            return [
                'badge' => '<span class="badge badge-warning">Relatório final em avaliação</span>',
                'nome' => 'Relatório final em avaliação',
            ];

       case 42:
        if (in_array($userCargo, ['3'])) {
            return [
                'badge' => '<span class="badge badge-danger">Relatório final necessita adequações</span>',
                'nome' => 'Relatório final necessita adequações',
            ];
        }

        return [
            'badge' => '<span class="badge badge-warning">Relatório final em avaliação</span>',
            'nome' => 'Relatório final em avaliação',
        ];

        case 5:
        case 51:
            return [
                'badge' => '<span class="badge badge-success">Finalizado</span>',
                'nome' => 'Finalizado',
            ];

        case 6:
        case 7:
            return [
                'badge' => '<span class="badge badge-warning">Em avaliação</span>',
                'nome' => 'Em avaliação',
            ];

        case 9:
            return [
                'badge' => '<span class="badge badge-danger">Cancelado</span>',
                'nome' => 'Cancelado',
            ];

        default:
            return [
                'badge' => '<span class="badge badge-danger">Erro estado</span>',
                'nome' => 'Erro estado',
            ];
    }
}

function getBotoesProjeto($proj, $user, $userId, $estado)
{
    // necessitaAlteracoes -> caso precise de um controle melhor na reprovação
    switch ($estado) {
        case 0:
            return [
                'botoes' => naoSubmetido($proj, $user),
                'necessitaAlteracoes' => false,
            ];

        case 1:
            return [
                'botoes' => emAvaliacao($proj, $user),
                'necessitaAlteracoes' => false,
            ];

        case 2:
            return [
                'botoes' => naoIniciado($proj, $userId),
                'necessitaAlteracoes' => false,
            ];

        case 3:
            return emExecucao($proj, $userId);

        case 4:
        case 41:
        case 42:
            return aguardandoRelatorio($proj, $userId);

        case 5:
        case 51:
            return [
                'botoes' => finalizado($proj, $user),
                'necessitaAlteracoes' => false,
            ];

        case 6:
        case 7:
            return [
                'botoes' => emAvaliacao($proj, $user),
                'necessitaAlteracoes' => false,
            ];

        case 9:
            return [
                'botoes' => cancelado($proj),
                'necessitaAlteracoes' => false,
            ];

        default:
            return [
                'botoes' => '',
                'necessitaAlteracoes' => false,
            ];
    }
}

function getEstadoRelatorio($estado)
{
    switch ($estado) {
        case 'em_avaliacao':
            return [
                'badge' => '<span class="badge badge-warning">Relatório em avaliação</span>',
                'nome' => 'Relatório em avaliação',
            ];

        case 'adequacoes':
            return [
                'badge' => '<span class="badge badge-danger">Relatório necessita adequações</span>',
                'nome' => 'Relatório necessita adequações',
            ];

        case 'aprovado':
            return [
                'badge' => '<span class="badge badge-success">Finalizado</span>',
                'nome' => 'Finalizado',
            ];

        default:
            return getEstadoProjeto(4);
    }
}
