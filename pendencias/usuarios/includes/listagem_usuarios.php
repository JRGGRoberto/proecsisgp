<?php
require_once __DIR__.'/../../../includes/funcoes/func_formatDateHour.php';
?>

<p class="text-muted mb-4">
    Selecione um usuário para visualizar suas propostas e relatórios pendentes.
</p>

<form method="get" class="mb-3">
    <input type="hidden" name="tipo" value="usuarios">  

    <div class="form-group">
        <label for="colegiado">Filtrar por colegiado:</label>

        <select
            name="colegiado"
            id="colegiado"
            class="custom-select custom-select-sm w-auto"
            onchange="this.form.submit()">

            <option value="" <?php echo empty($idColegiado) ? 'selected' : ''; ?>>
                Geral
            </option>

            <option value="agentes" <?php echo $idColegiado === 'agentes' ? 'selected' : ''; ?>>
                Agentes
            </option>

            <?php foreach ($colegiados as $colegiado) { ?>
                <option
                    value="<?php echo htmlspecialchars($colegiado->co_id); ?>"
                    <?php echo $idColegiado === $colegiado->co_id ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($colegiado->colegiado); ?>
                </option>
            <?php } ?>

        </select>
    </div>
</form>

<?php if ($mensagemNotificacao) { ?>
    <div class="alert alert-<?php echo $mensagemNotificacao['tipo'] === 'erro' ? 'danger' : 'success'; ?> alert-dismissible fade show">
        <?php echo htmlspecialchars($mensagemNotificacao['texto']); ?>

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
<?php } ?>

<div class="card mb-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Nome</th>
                        <th>Função</th>
                        <th class="text-center">Propostas</th>
                        <th class="text-center">Relatórios</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($usuariosPendentes)) { ?>

                        <?php foreach ($usuariosPendentes as $usuario) { ?>

                            <?php
                                $idAccordion = 'pendencia_'.md5($usuario['id']);
                            $idModal = 'modalNotificar_'.md5($usuario['id']);
                            $total = $usuario['projetos'] + $usuario['relatorios'];
                            ?>

                            <tr
                                data-toggle="collapse"
                                data-target="#<?php echo $idAccordion; ?>"
                                aria-expanded="false"
                                aria-controls="<?php echo $idAccordion; ?>"
                                style="cursor: pointer;"
                            >
                                <td>
                                    <?php echo htmlspecialchars($usuario['nome']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($usuario['funcao']); ?>
                                </td>

                                <td class="text-center">
                                    <?php echo $usuario['projetos']; ?>
                                </td>

                                <td class="text-center">
                                    <?php echo $usuario['relatorios']; ?>
                                </td>

                                <td class="text-center">
                                    <?php echo $total; ?>
                                </td>
                            </tr>

                            <!-- accordion -->
                            <tr>
                                <td colspan="5" class="p-0 border-0">
                                    <div class="collapse" id="<?php echo $idAccordion; ?>">
                                        <div class="p-3 bg-light">
                                            <!-- propostas -->
                                            <div class="bg-dark text-white px-3 py-2 rounded-top">
                                                📃 Propostas pendentes
                                                <span class="badge badge-light float-right">
                                                    <?php echo $usuario['projetos']; ?>
                                                </span>
                                            </div>

                                            <?php if (!empty($usuario['lista_propostas'])) { ?>

                                                <div class="table-responsive">
                                                    <table class="table table-sm table-hover table-bordered bg-white mb-0">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Protocolo</th>
                                                                <th>Título</th>
                                                                <th class="text-center">Fase</th>
                                                                <th class="text-center">Data de criação</th>
                                                                <th class="text-center">Dias parados</th>
                                                                <th class="text-center">Visualizar</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <?php foreach ($usuario['lista_propostas'] as $item) { ?>
                                                                <tr>
                                                                    <td class="text-center align-middle">
                                                                        <?php echo htmlspecialchars($item->protocolo ?? ''); ?>
                                                                    </td>

                                                                    <td class="align-middle">
                                                                        <?php echo htmlspecialchars($item->titulo ?? ''); ?>
                                                                    </td>

                                                                    <td class="text-center align-middle">
                                                                        <?php echo htmlspecialchars($item->fase_seq ?? ''); ?>
                                                                    </td>

                                                                    <td class="text-center align-middle">
                                                                        <?php echo formatarData(htmlspecialchars($item->created_at ?? '')); ?>
                                                                    </td>

                                                                    <td class="text-center align-middle">
                                                                        <span class="badge badge-warning px-2 py-1">
                                                                            <?php echo $item->dias_parados; ?> dias
                                                                        </span>
                                                                    </td>
                                                                    
                                                                    <td class="text-center align-middle">
                                                                        <a href="../propostas/visualizar.php?id=<?php echo htmlspecialchars($item->id_ref); ?>&v=<?php echo htmlspecialchars($item->versao); ?>&w=1"
                                                                        target="_blank"
                                                                        class="btn btn-success btn-sm text-nowrap d-inline-block">
                                                                            📃 Projeto
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php } else { ?>
                                                <p class="text-muted mb-3">
                                                    Nenhuma proposta pendente.
                                                </p>
                                            <?php } ?>

                                            <!-- reltorios -->
                                            <div class="bg-dark text-white px-3 py-2 rounded-top mt-3">
                                                📋 Relatórios pendentes
                                                <span class="badge badge-light float-right">
                                                    <?php echo $usuario['relatorios']; ?>
                                                </span>
                                            </div>

                                            <?php if (!empty($usuario['lista_relatorios'])) { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-hover table-bordered bg-white mb-0">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Protocolo</th>
                                                                <th>Título</th>
                                                                <th class="text-center">Fase</th>
                                                                <th class="text-center">Data de criação</th>
                                                                <th class="text-center">Dias parados</th>
                                                                <th class="text-center">Visualizar</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <?php foreach ($usuario['lista_relatorios'] as $item) { ?>
                                                                <tr>
                                                                    <td class="text-center align-middle">
                                                                        <?php echo htmlspecialchars($item->protocolo ?? ''); ?>
                                                                    </td>

                                                                    <td class="align-middle">
                                                                        <?php echo htmlspecialchars($item->titulo ?? ''); ?>
                                                                    </td>

                                                                    <td class="text-center align-middle">
                                                                        <?php echo htmlspecialchars($item->fase_seq ?? ''); ?>
                                                                    </td>

                                                                                                                                                                                                        <td class="text-center align-middle">
                                                                        <?php echo formatarData(htmlspecialchars($item->created_at ?? '')); ?>
                                                                    </td>

                                                                    <td class="text-center align-middle">
                                                                        <span class="badge badge-warning px-2 py-1">
                                                                            <?php echo $item->dias_parados; ?> dias
                                                                        </span>
                                                                    </td>
                                                                    
                                                                    <td class="text-center align-middle">
                                                                        <?php
                                                                            $tipoRel = $item->tipo_relatorio === 'pa' ? 'editarp.php' : 'editarf.php';
                                                                ?>

                                                                        <a href="../relatorio/<?php echo $tipoRel; ?>?id=<?php echo htmlspecialchars($item->id_ref); ?>"
                                                                        target="_blank" class="btn btn-success btn-sm text-nowrap d-inline-block">
                                                                            📋 Relatório
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            <?php } else { ?>

                                                <p class="text-muted mb-3">
                                                    Nenhum relatório pendente.
                                                </p>

                                            <?php } ?>

                                            <div class="d-flex mt-3">
                                                <button
                                                    type="button"
                                                    class="btn btn-primary"
                                                    data-toggle="modal"
                                                    data-target="#<?php echo $idModal; ?>"
                                                >
                                                    📩 Notificar
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </td>
                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Nenhum usuário com pendências encontrado.
                            </td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- notificacao modal -->
<?php foreach ($usuariosPendentes as $usuario) { ?>

    <?php
        $idModal = 'modalNotificar_'.md5($usuario['id']);

    $itensNotificacao = array_merge(
        $usuario['lista_propostas'],
        $usuario['lista_relatorios']
    );

    $temNotificacaoRecente = false;
    ?>

    <div
        class="modal fade"
        id="<?php echo $idModal; ?>"
        tabindex="-1"
        role="dialog"
        aria-labelledby="<?php echo $idModal; ?>Label"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">

                <!-- modal header -->
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="<?php echo $idModal; ?>Label">
                            📫 Notificar responsável
                        </h5>

                        <small class="text-muted">
                            <?php echo htmlspecialchars($usuario['nome']); ?>
                            — <?php echo htmlspecialchars($usuario['email']); ?>
                        </small>
                    </div>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>×</span>
                    </button>
                </div>

                <!-- form post  -->
                <form method="POST" action="">
                    <input
                        type="hidden"
                        name="id_usuario"
                        value="<?php echo htmlspecialchars($usuario['id']); ?>"
                    >

                    <!-- modal body -->
                    <div class="modal-body">
                        <p class="text-muted">
                            Selecione as propostas e os relatórios que deseja incluir na notificação.
                        </p>

                        <div class="table-responsive">
                            <table class="table table-sm table-hover table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center" style="width: 8%;">
                                            Selecionar
                                        </th>
                                        <th>Título</th>
                                        <th>Protocolo</th>
                                        <th>Processo</th>
                                        <th class="text-center">Fase</th>
                                        <th class="text-center">Dias parados</th>
                                        <th class="text-center">Visualizar</th>
                                        <th class="text-center">Última notificação</th>
                                    </tr>
                                </thead>

                                <tbody>
                                   <?php foreach ($itensNotificacao as $item) { ?>
                                        <?php
                                            $ultimaNotificacao = $item->ultima_notificacao;

                                       $bloqueada = false;
                                       $diasRestantes = 0;

                                       if ($ultimaNotificacao) {
                                           // seta o tempo da notificacao +7 dias após envio
                                           $dataLimite = new DateTime($ultimaNotificacao);
                                           $dataLimite->modify('+7 days');

                                           // compara com a data atual com esses 7 dias
                                           $agora = new DateTime();
                                           $bloqueada = $agora < $dataLimite;

                                           if ($bloqueada) {
                                               $intervalo = $agora->diff($dataLimite);
                                               $diasRestantes = $intervalo->days;

                                               // horas > 0
                                               if ($intervalo->h > 0 || $intervalo->i > 0 || $intervalo->s > 0) {
                                                   ++$diasRestantes;
                                               }
                                           }
                                       }

                                       // Define o caminho para visualizar a pendência
                                       if ($item->processo === 'proposta') {
                                           $linkVisualizacao = '../propostas/visualizar.php?id='
                                               .urlencode($item->id_ref)
                                               .'&v='.urlencode($item->versao)
                                               .'&w=1';

                                           $textoVisualizacao = '📄 Proposta';
                                       } else {
                                           $pagina = $item->tipo_relatorio === 'pa'
                                               ? 'editarp.php'
                                               : 'editarf.php';

                                           $linkVisualizacao = '../relatorio/'.$pagina
                                               .'?id='.urlencode($item->id_ref);

                                           $textoVisualizacao = '📋 Relatório';
                                       }
                                       ?>

                                        <tr
                                            class="linha-pendencia <?php echo $bloqueada ? 'text-muted' : ''; ?>"
                                            style="cursor: pointer;"
                                            onclick="alternarPendencia(this)"
                                        >
                                            <td class="text-center align-middle">
                                                <input
                                                    type="checkbox"
                                                    class="check-pendencia"
                                                    name="pendencias[]"
                                                    value="<?php echo htmlspecialchars($item->id); ?>"
                                                    <?php echo $bloqueada ? 'disabled' : ''; ?>
                                                    onclick="event.stopPropagation();"
                                                >
                                            </td>

                                            <td class="align-middle">
                                                <?php echo htmlspecialchars($item->titulo ?? ''); ?>
                                            </td>

                                            <td class="text-center align-middle">
                                                <?php echo htmlspecialchars($item->protocolo ?? ''); ?>
                                            </td>

                                            <td class="align-middle">
                                                <?php echo $item->processo === 'proposta'
                                                   ? 'Proposta'
                                                   : 'Relatório'; ?>
                                            </td>

                                            <td class="text-center align-middle">
                                                <?php echo htmlspecialchars($item->fase_seq ?? ''); ?>
                                            </td>

                                            <td class="text-center align-middle">
                                                <span class="badge badge-warning px-2 py-1">
                                                    <?php echo $item->dias_parados; ?> dias
                                                </span>
                                            </td>

                                            <td class="text-center align-middle">
                                                <a
                                                    href="<?php echo htmlspecialchars($linkVisualizacao); ?>"
                                                    target="_blank"
                                                    class="btn btn-success btn-sm text-nowrap d-inline-block">
                                                    <?php echo $textoVisualizacao; ?>
                                                </a>
                                            </td>

                                            <td class="text-center align-middle">
                                                <?php if ($ultimaNotificacao) { ?>
                                                    <span class="badge badge-primary"><?php echo date('d/m/Y', strtotime($ultimaNotificacao)); ?></span>
                                                    <?php if ($bloqueada) { ?>
                                                        <small class=" badge badge-secondary">
                                                            ⏳ Aguarde <?php echo $diasRestantes; ?>  
                                                            <?php echo $diasRestantes === 1 ? 'dia' : 'dias'; ?>.
                                                        </small>
                                                    <?php } ?>
                                                <?php } else { ?>
                                                    <span class="">Sem registro.</span>
                                                <?php } ?>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                    <?php if (empty($itensNotificacao)) { ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                Nenhuma pendência encontrada.
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- modal footer -->
                    <div class="modal-footer">
                        <button
                            type="submit"
                            class="btn btn-primary"
                            <?php echo empty($itensNotificacao) ? 'disabled' : ''; ?>
                        >
                            📩 Enviar notificação
                        </button>

                        <button
                            type="button"
                            class="btn btn-danger"
                            data-dismiss="modal"
                        >
                            Fechar
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

<?php } ?>

<script>
    function alternarPendencia(linha) {
        const checkbox = linha.querySelector('.check-pendencia');

        if (checkbox.disabled) {
            return;
        }

        checkbox.checked = !checkbox.checked;
    }
</script>