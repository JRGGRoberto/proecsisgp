
<?php

require '../vendor/autoload.php';

require_once '../includes/funcoes/func_mudaAbreviacao.php';

function mailNotificarPendencias($itensPendentes, $email_avaliador, $nome_avaliador)
{
    $tipo = 1;

    $destinatario = $email_avaliador;
    $nome = $nome_avaliador;

    $assunto = 'Notificação de avaliações pendentes.';

    $listaPendencias = '';
    $dataAtual = date('d/m/Y');

    foreach ($itensPendentes as $index => $item) {

        $tipoProcesso = $item->processo === 'proposta'
            ? 'Proposta'
            : 'Relatório';

        $corFundo = $index % 2 === 0 ? '#ffffff' : '#f5f5f5';

        $listaPendencias .= '
            <tr style="background-color: '.$corFundo.';">
                <td style="padding: 10px; border: 1px solid #ddd;">
                    '.htmlspecialchars($item->titulo ?? '').'
                </td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    '.htmlspecialchars($item->protocolo ?? '').'
                </td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    '.$tipoProcesso.'
                </td>
                <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                    '.htmlspecialchars((string) ($item->fase_seq ?? '')).'
                </td>
                <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                    '.(int) $item->dias_parados.' dias
                </td>
            </tr>
        ';
    }

    $mensagem = '
        <div style="font-family: Arial, Helvetica, sans-serif; color: #333333; max-width: 900px; margin: 0 auto;">

            <p style="font-size: 15px; margin-top: 0;">
                Olá, <strong>'.htmlspecialchars($nome).'</strong>.
            </p>

            <p style="font-size: 14px; line-height: 1.6; color: #555555;">
                Identificamos que existem processos aguardando sua avaliação
                no Sistema de Gerenciamento de Projetos da PROEC.
            </p>

            <p style="font-size: 14px; font-weight: bold; margin-top: 25px; margin-bottom: 12px;">
                Confira abaixo as pendências identificadas:
            </p>

            <table cellpadding="0" cellspacing="0" style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 13px;">
                <thead>
                    <tr style="background-color: #145c06; color: #ffffff;">
                        <th style="padding: 10px; border: 1px solid #145c06; text-align: left;">Título</th>
                        <th style="padding: 10px; border: 1px solid #145c06; text-align: left;">Protocolo</th>
                        <th style="padding: 10px; border: 1px solid #145c06; text-align: left;">Processo</th>
                        <th style="padding: 10px; border: 1px solid #145c06; text-align: center;">Fase</th>
                        <th style="padding: 10px; border: 1px solid #145c06; text-align: center;">Dias parados</th>
                    </tr>
                </thead>
                <tbody>
                    '.$listaPendencias.'
                </tbody>
            </table>

            <p style="font-size: 13px; line-height: 1.6; color: #666666; margin-top: 20px;">
                Em caso de dúvidas, entre em contato com o Chefe de Divisão responsável pelo seu Campus.
            </p>

            <div style="padding: 15px; text-align: center; color: #888888; font-size: 11px;">
                Este e-mail é uma notificação automática do Sistema de
                Gerenciamento de Projetos da PROEC.
                <br>
                Enviado em '.$dataAtual.'
            </div>
        </div>
    ';

    $dados = [
        'tipo' => $tipo,
        'destinatario' => $destinatario,
        'nome' => $nome,
        'assunto' => $assunto,
        'mensagem' => $mensagem,
    ];

    return $dados;
}
