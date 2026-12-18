<?php

function getEstadoProjeto($estado, $userCargo = null)
{
    switch ($estado) {
        case 0:
            return [
                'badge' => '<span class="badge badge-info">Não submetido</span>',
                'nome' => 'Não submetido',
            ];
            break;

        case 1:
            return [
                'badge' => '<span class="badge badge-warning">Em avaliação</span>',
                'nome' => 'Em avaliação',
            ];
            break;

        case 2:
            return [
                'badge' => '<span class="badge badge-secondary">Não iniciado</span>',
                'nome' => 'Não iniciado',
            ];
            break;

        case 3:
            return [
                'badge' => '<span class="badge badge-primary">Em execução</span>',
                'nome' => 'Em execução',
            ];
            break;
        case 4:
            return [
                'badge' => '<span class="badge badge-info">Aguardando relatório final</span>',
                'nome' => 'Aguardando relatório final',
            ];
            break;

        case 41:
            return [
                'badge' => '<span class="badge badge-warning">Relatório final em avaliação</span>',
                'nome' => 'Relatório final em avaliação',
            ];
            break;

        case 42:
            if (in_array($userCargo, ['3'])) {
                return [
                    'badge' => '<span class="badge badge-danger">Relatório final necessita adequações</span>',
                    'nome' => 'Relatório final necessita adequações',
                ];
            }
            break;

            return [
                'badge' => '<span class="badge badge-warning">Relatório final em avaliação</span>',
                'nome' => 'Relatório final em avaliação',
            ];
            break;

        case 5:
        case 51:
            return [
                'badge' => '<span class="badge badge-success">Finalizado</span>',
                'nome' => 'Finalizado',
            ];
            break;

        case 6:
        case 7:
            return [
                'badge' => '<span class="badge badge-warning">Em avaliação</span>',
                'nome' => 'Em avaliação',
            ];
            break;

        case 9:
            return [
                'badge' => '<span class="badge badge-danger">Cancelado</span>',
                'nome' => 'Cancelado',
            ];
            break;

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
            break;

        case 1:
            return [
                'botoes' => emAvaliacao($proj, $user),
                'necessitaAlteracoes' => false,
            ];
            break;

        case 2:
            return [
                'botoes' => naoIniciado($proj, $userId),
                'necessitaAlteracoes' => false,
            ];
            break;

        case 3:
            return emExecucao($proj, $userId);
            break;

        case 4:
        case 41:
        case 42:
            return aguardandoRelatorio($proj, $userId);
            break;

        case 5:
        case 51:
            return [
                'botoes' => finalizado($proj, $user),
                'necessitaAlteracoes' => false,
            ];
            break;

        case 6:
        case 7:
            return [
                'botoes' => emAvaliacao($proj, $user),
                'necessitaAlteracoes' => false,
            ];
            break;

        case 9:
            return [
                'botoes' => cancelado($proj),
                'necessitaAlteracoes' => false,
            ];
            break;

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
            break;

        case 'adequacoes':
            return [
                'badge' => '<span class="badge badge-danger">Relatório necessita adequações</span>',
                'nome' => 'Relatório necessita adequações',
            ];
            break;

        case 'aprovado':
            return [
                'badge' => '<span class="badge badge-success">Finalizado</span>',
                'nome' => 'Finalizado',
            ];
            break;

        default:
            return getEstadoProjeto(4);
    }
}
