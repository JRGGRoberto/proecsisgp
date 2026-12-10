<?php

use App\Entity\EmailService;
use App\Entity\Notificacoes;
use App\Entity\Notificacoes_Pendencias;
use App\Entity\Outros;
use App\Entity\Pendencias;

$campusUser = $user['ca_nome'];
$idUser = $user['id'];

$processosPendentes = Pendencias::getRegistrosCampus($campusUser);

$obPendencia = new Pendencias();

$erroNotificacao = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pendencias'])) {
    $idUsuario = $_POST['id_usuario'] ?? '';
    $idsSelecionados = $_POST['pendencias']; // ids selecionados no checkbox

    // garante que n teve problema no envio
    if (!is_array($idsSelecionados) || empty($idUsuario) || empty($idsSelecionados)) {
        $erroNotificacao = 'Seleção inválida.';
    } else {
        // lista usuarios -> seleciona um -> seleciona pendencias -> confirma que pendencia é do usuario
        $pendenciasUsuario = array_filter(
            $processosPendentes,
            function ($pendencia) use ($idUsuario) {
                return $pendencia->id_avaliador === $idUsuario;
            }
        );

        $itensNotificacao = array_filter(
            $pendenciasUsuario,
            function ($pendencia) use ($idsSelecionados) {
                return in_array($pendencia->id, $idsSelecionados, true);
            }
        );

        // garante q os ids puxados sejam do responsável notificado
        if (count($itensNotificacao) !== count($idsSelecionados)) {
            $itensNotificacao = [];
            $erroNotificacao = 'Uma ou mais pendências selecionadas são inválidas.';
        } else {
            $itensNotificacao = array_values($itensNotificacao);

            $pendenciaNaoResolvida = [];
            $pendenciaResolvida = [];

            foreach ($itensNotificacao as $item) {
                // verifica se já n foi resolvida a pendencia antes de fazer o post
                if ($item->processo === 'proposta') {
                    $sql = "select id
                            from avaliacoes
                            where id = '$item->id_avaliacao'
                            and resultado = 'e'";
                } else {
                    $sql = "select av.id
                            from avaliacoes_rel av
                            inner join relats r
                                on r.id = av.id_rel
                                and r.ver = av.ver
                            where av.id = '$item->id_avaliacao'
                            and av.resultado = 'n'
                            and r.publicado is null
                            and r.ver = (
                                select MAX(r2.ver)
                                from relats r2
                                where r2.id = r.id
                            )";
                }

                $resultado = Outros::qry($sql);

                if (count($resultado) > 0) {
                    $pendenciaNaoResolvida[] = $item;
                } else {
                    $pendenciaResolvida[] = $item;
                }
            }

            // se a pendencia já tiver sido acertada antes da lista tiver sido atualizada diaramente pelo cron:
            if (count($pendenciaResolvida) > 0) {
                $itensNotificacao = [];
                $listaResolvidas = '';

                foreach ($pendenciaResolvida as $item) {
                    $listaResolvidas .= '<br><li>'
                        .'<strong>Responsável:</strong> '.htmlspecialchars($item->responsavel_nome)
                        .'<br><strong>Protocolo:</strong> '.htmlspecialchars($item->protocolo)
                        .'<br><strong>Processo:</strong> '.htmlspecialchars($item->titulo)
                        .'</li>';
                }

                $erroNotificacao = 'Uma ou mais pendências selecionadas já foram resolvidas. A notificação não foi enviada.
                <br>Para continuar, faça uma nova tentativa sem selecionar as pendências abaixo:
                <ul>'.$listaResolvidas.'</ul>
                ';
            // senao envia normalmente a notificacação
            } else {
                $itensNotificacao = $pendenciaNaoResolvida;

                // puxa as informações do cara através da pendencia
                $item = $itensNotificacao[0];

                $obNotificacao = new Notificacoes();

                $obNotificacao->id_usuario = $idUser;
                $obNotificacao->destinatario = $item->responsavel_email;
                $obNotificacao->nome_destinatario = $item->responsavel_nome;
                $obNotificacao->categoria = 'pendencias';
                $obNotificacao->assunto = 'Notificação de avaliações pendentes';
                $obNotificacao->mensagem = 'Notificação de pendências em preparação.';
                $obNotificacao->status = 'pendente';

                if ($obNotificacao->cadastrar()) {
                    // notificacoes -> notificacoes_pendencias (1 notificacao = várias pendencias)
                    foreach ($itensNotificacao as $item) {
                        $obNotificacaoPendencia = new Notificacoes_Pendencias();

                        $obNotificacaoPendencia->id_notificacao = $obNotificacao->id;
                        $obNotificacaoPendencia->processo = $item->processo;
                        $obNotificacaoPendencia->id_avaliacao = $item->id_avaliacao;
                        $obNotificacaoPendencia->id_ref = $item->id_ref;
                        $obNotificacaoPendencia->protocolo = $item->protocolo;
                        $obNotificacaoPendencia->titulo = $item->titulo;

                        $obNotificacaoPendencia->cadastrar();
                    }

                    $obEmailService = new EmailService();
                    $resultadoEmail = $obEmailService->notificarPendencias(
                        $itensNotificacao,
                        $obNotificacao
                    );

                    // confirma o envio da notificacao pelo email
                    $obNotificacao->status = $resultadoEmail ? 'enviado' : 'erro';
                    $obNotificacao->atualizarStatus();

                    if ($resultadoEmail) {
                        $dataNotificacao = date('Y-m-d H:i:s');

                        foreach ($itensNotificacao as $item) {
                            $obPendencia->atualizar($item, $dataNotificacao);

                            // Atualiza também o objeto usado na listagem
                            $item->ultima_notificacao = $dataNotificacao;
                        }
                    }
                } else {
                    $erroNotificacao = 'Não foi possível cadastrar a notificação.';
                }
            }
        }
    }

    $_SESSION['mensagemNotificacao'] = $erroNotificacao
    ? ['tipo' => 'erro', 'texto' => $erroNotificacao]
    : ['tipo' => 'sucesso', 'texto' => 'Notificação enviada com sucesso para o responsável!'];

    header('location: ./');
    exit;
}
