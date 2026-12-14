<?php
$tituloHeader = '';
switch ($tf) {
  case 'fi':
    $tituloHeader = 'RELATÓRIO FINAL DE AÇÃO DE EXTENSÃO E CULTURA';
    break;
  case 'pr':
    $tituloHeader = 'RELATÓRIO FINAL DE AÇÃO DE EXTENSÃO E CULTURA<BR>E solicitação de PRORROGAÇÃO DE PRAZO';
    break;
  case 're':
    $tituloHeader = 'RELATÓRIO FINAL DE AÇÃO DE EXTENSÃO E CULTURA<BR>E solicitação de RENOVAÇÃO';
    break;
  default:
    $tituloHeader = 'não definido';
    break;
}

if (isset($editar)) {
  if (is_null($editar) || $editar == 'readonly') {
    $editar = ' readonly ';
  } else {
    $editar = '';
  }
} else {
  $editar = ' readonly ';
}

?>
<main>
  <section  id="SectionVoltar">
    
    <button class="btn btn-success btn-sm float-right" id="backBtn">Voltar</button>
  
  </section>
  <hr>
  <h4 style="text-align: center">ANEXO V</h4>
  <h3 class="mt-3" style="text-align: center"><?php echo $tituloHeader; ?></h3>

  <form name="formAnexo" id="formAnexo" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_prof" value="<?php echo $obProjeto->id_prof; ?>">
    <input type="hidden" name="tabela" value="projetos">
    <input type="hidden" name="valida" value="ok">
<hr>

<div class="card mb-4">
    <div class="card-header">
        <strong>
            Importar dados do Relatório Final (PDF)
        </strong>
    </div>

    <div class="card-body">
        <p class="mb-3">
            Selecione o PDF do Relatório Final para resgatar os dados do documento.
        </p>
        <div class="alert alert-info mb-3" role="alert">
            <strong>Observação:</strong>
            Devido às diferenças entre os templates dos relatórios, alguns campos
            podem não ser extraídos automaticamente. Por isso, confira os dados
            preenchidos e, quando necessário, realize a inserção manual.
            <br>
            <strong>O arquivo inserido será anexado ao relatório apenas após clicar em "Salvar" no final do formulário. </strong>
        </div>

        <div class="form-group ">
            <label for="pdfRelatorio">
                <small>Arquivo PDF do relatório</small>
            </label>
            <input
                type="file"
                class="form-control-file"
                id="pdfRelatorio"
                accept="application/pdf"
            >

        </div>

        <button
            type="button"
            class="btn btn-primary"
            id="btnExtrairPdf"
        >
            Extrair dados do PDF
        </button>

        <div id="resultadoPdf" class="mt-3"></div>

    </div>
</div>

<hr>

<div class="form-group">
    <label>
      <h5><?php echo $n = 1; ?>. Título da proposta</h5>
    </label>
    <input
      type="text"
      class="form-control"
      value="<?php echo $obProjeto->titulo; ?>"
      readonly
    >
</div>

<hr>

<div class="form-group">
    <label>
      <h5><?php echo ++$n; ?>. Protocolo da proposta</h5>
    </label>
    <input
      type="text"
      class="form-control"
      name="protocolo"
      readonly
      value="<?php echo $obProjeto->protocolo; ?>"
    >
</div>

<hr>

<div class="form-group">
    <label>
        <h5><?php echo ++$n; ?>. Coordenador(a)</h5>
    </label>
    <input
        type="text"
        class="form-control"
        name="coordNome"
        readonly
        value="<?php echo $obProjeto->nome_prof; ?>"
    >
</div>

<hr>

<!-- visita tecnica -->
<div class="row">
    <div class="col">
        <div class="form-group">
            <label for="visita_tec_qtd">
                <h5><?php echo ++$n; ?>. Quantidade de visitas técnicas realizadas</h5>
            </label>
            <input
                type="number"
                id="visita_tec_qtd"
                name="visita_tec_qtd"
                class="form-control my-2 w-25"
                min="0"
                value="<?php echo $relatorio->visita_tec_qtd; ?>"
                <?php echo $editar; ?>
            >
        </div>
    </div>
</div>

<hr>

<label>
    <h5><?php echo ++$n; ?>. Contato do Coordenador</h5>
</label>

<div class="row">
    <div class="form-group col">
        <label>
            <h6><?php echo $n; ?>.1. Telefone</h6>
        </label>
        <input
            type="text"
            class="form-control"
            name="tel"
            readonly
            value="<?php echo $obProfessor->telefone; ?>"
        >
    </div>

    <div class="form-group col">
        <label>
            <h6><?php echo $n; ?>.2. Email</h6>
        </label>
        <input
            type="text"
            class="form-control"
            name="email"
            readonly
            value="<?php echo $obProfessor->email; ?>"
        >
    </div>
</div>

<hr>

<div class="form-group">
    <label>
        <h5><?php echo ++$n; ?>. Colegiado de Curso*/ Setor</h5>
    </label>
    <input
        type="text"
        class="form-control"
        name="cursosetor"
        readonly
        value="<?php echo $cursosetor; ?>"
    >
</div>

<hr>

<?php
$periodo_ini1 = substr($obProjeto->vigen_ini, 0, 10);
$periodo_fim1 = substr($obProjeto->vigen_fim, 0, 10);

if ($tf == 're') {
    $periodo_ini2 = null;
    if (!is_null($relatorio->periodo_renov_ini)) {
        $periodo_ini2 = substr($relatorio->periodo_renov_ini, 0, 10);
    }

    $periodo_fim2 = null;
    if (!is_null($relatorio->periodo_renov_fim)) {
        $periodo_fim2 = substr($relatorio->periodo_renov_fim, 0, 10);
    }
}

if ($tf == 'pr') {
    $periodo_fim3 = null;
    if (!is_null($relatorio->periodo_prorroga_fim)) {
        $periodo_fim3 = substr($relatorio->periodo_prorroga_fim, 0, 10);
    }
}
?>

<div class="form-group">
    <label>
        <h5><?php echo ++$n; ?>. Período que se refere o Relatório</h5>
    </label>

    <br>
    <strong>Inicial - Original</strong>

    <div class="row">
        <div class="col-3">
            <div class="form-group">
                <label>Início</label>
                <input
                    type="date"
                    class="form-control"
                    value="<?php echo $periodo_ini1; ?>"
                    readonly
                >
            </div>
        </div>

        <div class="col-3">
            <div class="form-group">
                <label>Fim</label>
                <input
                    type="date"
                    class="form-control"
                    value="<?php echo $periodo_fim1; ?>"
                    readonly
                >
            </div>
        </div>
    </div>

    <?php if ($tf == 're') { ?>
        <br>
        <strong>Renovação</strong>

        <div class="row">
            <div class="col-3">
                <div class="form-group">
                    <label>Início para renovação</label>
                    <input
                        type="date"
                        name="periodo_renov_ini"
                        id="periodo_renov_ini"
                        class="form-control"
                        value="<?php echo $periodo_ini2; ?>"
                        required
                        <?php echo $editar; ?>
                    >
                </div>
            </div>

            <div class="col-3">
                <div class="form-group">
                    <label>Fim, para renovação</label>
                    <input
                        type="date"
                        name="periodo_renov_fim"
                        id="periodo_renov_fim"
                        class="form-control"
                        value="<?php echo $periodo_fim2; ?>"
                        required
                        <?php echo $editar; ?>
                    >
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if ($tf == 'pr') { ?>
        <br>
        <strong>Prorrogação</strong>

        <div class="row">
            <div class="col-3">
                <div class="form-group">
                    <label>Até</label>
                    <input
                        type="date"
                        name="periodo_prorroga_fim"
                        id="periodo_prorroga_fim"
                        class="form-control"
                        value="<?php echo $periodo_fim3; ?>"
                        required
                        <?php echo $editar; ?>
                    >
                </div>
            </div>
        </div>

        <p>
            A prorrogação deve ter tempo máximo de 25% do período
            inicial e final informado no projeto.
        </p>
    <?php } ?>
</div>

<div class="card mb-3">
    <div class="card-body">

        <div class="form-group">
            <label>
                <h5><?php echo ++$n; ?>. Carga semanal*:</h5>
            </label>
            <input
                type="number"
                min="0"
                max="44"
                class="form-control col-2"
                required
                name="ch_semanal"
                value="<?php echo $relatorio->ch_semanal; ?>"
                <?php echo $editar; ?>
            >
        </div>

        <hr>

        <div class="form-group mb-0">
            <label>
                <h5><?php echo ++$n; ?>. Dimensão do Projeto Executado</h5>
            </label>

            <table>
                <tr>
                    <th>Público</th>
                    <th style="padding-left: 15px;">Quantidade</th>
                </tr>
                <tr>
                    <th>Membros da comunidade externa</th>
                    <td>
                        <input
                            type="number"
                            min="0"
                            max="44"
                            class="form-control ml-2"
                            name="dim_mem_com_ex"
                            value="<?php echo $relatorio->dim_mem_com_ex; ?>"
                            <?php echo $editar; ?>
                        >
                    </td>
                </tr>
                <tr>
                    <th>Discentes</th>
                    <td>
                        <input
                            type="number"
                            min="0"
                            max="44"
                            class="form-control ml-2"
                            name="dim_disc"
                            value="<?php echo $relatorio->dim_disc; ?>"
                            <?php echo $editar; ?>
                        >
                    </td>
                </tr>
                <tr>
                    <th>Docentes</th>
                    <td>
                        <input
                            type="number"
                            min="0"
                            max="44"
                            class="form-control ml-2"
                            name="dim_doce"
                            value="<?php echo $relatorio->dim_doce; ?>"
                            <?php echo $editar; ?>
                        >
                    </td>
                </tr>
                <tr>
                    <th class="">Agentes universitários e Estagiários</th>
                    <td>
                        <input
                            type="number"
                            min="0"
                            max="44"
                            class="form-control ml-2"
                            name="dim_agent_estag"
                            value="<?php echo $relatorio->dim_agent_estag; ?>"
                            <?php echo $editar; ?>
                        >
                    </td>
                </tr>
            </table>
        </div>

    </div>
</div>

<hr>

<div class="row">
    <div class="col">
        <div class="form-group">
            <label>
              <h5><?php echo ++$n; ?>. Certificação</h5>
            </label>
            <div>Se deseja solicitar certificados, anexe uma planilha com os seguintes dados:
              <ul>
                <li>Nome do participante</li>
                <li>CPF</li>
                <li>Tipo de participação</li>
                <li>Carga horária total</li>
                <li>Frequência</li>
                <li>Aproveitamento</li>
              </ul>
            </div>
        </div>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="col">
        <div class="form-group">
          <label for="atividades">
            <h5><?php echo ++$n; ?>. Atividades executadas</h5>
          </label>
          <div id="sumnot_atividades"><?php echo $relatorio->atividades; ?></div>
          <textarea id="atividades" name="atividades" rows="10" hidden ></textarea>
        </div>
      </div>
    </div>

    <hr>

    <?php if ($tf == 'pr') { ?>

    <div class="row">
      <div class="col">
        <div class="form-group">
          <label>
            <h5><?php echo ++$n; ?>. Atividades a serem desenvolvidas no próximo período – quando da solicitação de prorrogação do prazo</h5>
          </label>
          <div id="sumnot_atvd_prox_per"><?php echo $relatorio->atvd_prox_per; ?></div>
          <textarea id="atvd_prox_per" name="atvd_prox_per" rows="10" hidden ></textarea>
        </div>
      </div>
    </div>
    <hr>

    <?php } ?>
    <div class="row">
      <div class="col">
        <div class="form-group">
          <label>
            <h5><?php echo ++$n; ?>. Relatório técnico-científico do Projeto Executado</h5>
          </label>
          <div id="sumnot_rel_tec_cien_executado"><?php echo $relatorio->rel_tec_cien_executado; ?></div>
          <textarea id="rel_tec_cien_executado" name="rel_tec_cien_executado" rows="10" hidden ></textarea>
        </div>
      </div>
    </div>

    <hr>

    <div class="row">
      <div class="col">
        <div class="form-group">
          <label>
            <h5><?php echo ++$n; ?>. Divulgação científico-acadêmica e técnico-extensionistas</h5>
          </label>
          <div id="sumnot_divulgacao"><?php echo $relatorio->divulgacao; ?></div>
          <textarea id="divulgacao" name="divulgacao" rows="10" hidden ></textarea>
        </div>
      </div>
    </div>
    <hr>

    <div class="row">
      <div class="col">
        <div class="form-group">
          <label>
            <h5><?php echo ++$n; ?>. Relatório Financeiro</h5>
          </label>
          <div>Caso haja recursos envolvidos na ação, elaborar o Relatório Financeiro, utilize um modelo fornecido pela Pró-Reitoria de Administração e Finanças
          </div>
          <a href="https://praf.unespar.edu.br/downloads" target="_blank">Modelos PRAF</a>. Depois de preenchido, anexe o arquivo no seção Anexos.
        </div>
      </div>
    </div>
    <!--
    <?php if ($tf == 're') { ?>
    <div class="row">
      <div class="col">
        <div class="form-group">
          <label>
            <h5><?php echo ++$n; ?>. Relatório Financeiro</h5>
          </label>
          <div>Caso haja recursos envolvidos na ação, elaborar o Relatório Financeiro, utilize um modelo fornecido pela Pró-Reitoria de Administração e Finanças
          </div>
          <a href="https://praf.unespar.edu.br/downloads" target="_blank">Modelos PRAF</a>. Depois de preenchido, anexe o arquivo no seção Anexos.
        </div>
      </div>
    </div>

    <?php } ?> -->
    <div class="form-group">
      <h5 id="attc"><?php echo ++$n; ?>. Anexos</h5>
      <ul id="anexos"></ul>
        <?php if ($editar != ' readonly ') { ?>
          <iframe src="../upload/upload.php" frameborder="0" scrolling="no"></iframe>
        <?php } ?>
      <?php echo $anex; ?>
    </div>


    <hr>

    <div class="row" >
      <div class="col-3">
        <div class="form-group">
          <label>Data</label>
          <input type="date" name="data" class="form-control" id="dateAssing" value="<?php echo (substr($relatorio->created_at, 0, 10)) ?: date('Y-m-d'); ?>" required <?php echo $editar; ?>>
        </div>
      </div>
    </div>

    <div class="form-group" id="menuAvaliarVoltar">
      <?php
          if ($editar == '') {
              ?>
          <a href="javascript: submitSumbeter()" class="btn btn-success btn-sm" >↗️ Salvar </a>
      <?php } ?>
        <a href="javascript: history.go(-1)" class="btn btn-warning btn-sm" >↗️ Voltar </a>
    </div>

  <?php
    $path = explode('/', $_SERVER['REQUEST_URI']);
    $base = $_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['HTTP_HOST'];
    $caminhoFormJS = $base.'/'.$path[1].'/relatorio/forms.js';
    $caminhoFormJS = '<script src="'.$caminhoFormJS.'"></script>';
  ?>
      
    <input type="hidden" name="tabela" value="relatorios">
    <input id="anexosJS" name="anexosJS" type="text" hidden>
  </form>
</main>

<script>

document.getElementById('pdfRelatorio').addEventListener('change', function () {

    // Limpa os dados extraídos do PDF anterior
    document.querySelector('[name="visita_tec_qtd"]').value = '';
    document.querySelector('[name="ch_semanal"]').value = '';
    document.querySelector('[name="dim_mem_com_ex"]').value = '';
    document.querySelector('[name="dim_disc"]').value = '';
    document.querySelector('[name="dim_doce"]').value = '';
    document.querySelector('[name="dim_agent_estag"]').value = '';

    document.getElementById('periodo_renov_ini').value = '';
    document.getElementById('periodo_renov_fim').value = '';

    document.querySelector('[name="periodo_prorroga_fim"]').value

    [
        'atividades',
        'rel_tec_cien_executado',
        'divulgacao',
        'atvd_prox_per'
    ].forEach(nome => {
        const campo = document.getElementById(nome);

        if (!campo) return;

        campo.value = '';

        const grupo = campo.closest('.form-group');
        const editor = grupo?.querySelector('.note-editable');

        if (editor) {
            editor.innerHTML = '<p><br></p>';
        }

        const exibicao = document.getElementById('sumnot_' + nome);

        if (exibicao) {
            exibicao.textContent = '';
        }
    });

});

document.getElementById('btnExtrairPdf').addEventListener('click', async function () {

    const arquivo = document.getElementById('pdfRelatorio').files[0];
    const resultado = document.getElementById('resultadoPdf');
    const botao = this;

    const formData = new FormData();
    formData.append('debug', '1');
    formData.append('pdf', arquivo);

    botao.disabled = true;
    botao.textContent = 'Extraindo dados...';

    resultado.innerHTML = '';

    try {

        const resposta = await fetch('extrair_pdf.php', {
            method: 'POST',
            body: formData
        });

        const textoResposta = await resposta.text();

        //debug
          console.log('Status HTTP:', resposta.status);
          console.log('Resposta do servidor:', textoResposta);

        let data;

        try {
            data = JSON.parse(textoResposta);
        } catch (e) {
            throw new Error(
                'O servidor não retornou JSON válido. Comunique o suporte.'
            );
        }

        if (!resposta.ok || !data.ok) {
            throw new Error(data.erro || 'Erro ao extrair os dados do PDF.');
        }

        const dados = data.dados;
        
        function preencherCampo(nome, valor) {
            const campo = document.querySelector('[name="' + nome + '"]');

            if (!campo || valor === undefined || valor === null) {
                return;
            }

            // Sempre atualiza o campo original, que será enviado pelo formulário.
            campo.value = valor;

            // Se for um campo Summernote, atualiza também o editor visual.
            const grupo = campo.closest('.form-group');
            const editor = grupo?.querySelector('.note-editable');

            if (editor) {
                editor.textContent = valor;

                const placeholder = grupo.querySelector('.note-placeholder');

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            }

            // Atualiza a div de exibição, quando existir.
            const exibicao = document.getElementById('sumnot_' + nome);

            if (exibicao) {
                exibicao.textContent = valor;
            }
        }
        

        // Campos do relatório
        preencherCampo('visita_tec_qtd', dados['visita_tec_qtd']);

        preencherCampo('ch_semanal', dados['Carga horária semanal executada']);
        preencherCampo('dim_mem_com_ex', dados['Membros da comunidade externa']);
        preencherCampo('dim_disc', dados['Discentes']);
        preencherCampo('dim_doce', dados['Docentes']);
        preencherCampo('dim_agent_estag', dados['Agentes universitários e Estagiários']);

        // Datas de renovação/prorrogação, quando encontradas no PDF
        preencherCampo('periodo_renov_ini', dados['periodo_renov_ini']);
        preencherCampo('periodo_renov_fim', dados['periodo_renov_fim']);

        preencherCampo('periodo_prorroga_fim', dados['periodo_prorroga_fim']);

        //Campos de texto do documento
        preencherCampo('atividades', dados['atividades']);
        preencherCampo('rel_tec_cien_executado', dados['rel_tec_cien_executado']);
        preencherCampo('divulgacao', dados['divulgacao']);
        preencherCampo('atvd_prox_per', dados['atvd_prox_per']);

        // debug
        // const teste = document.getElementById('sumnot_atividades');

        // console.log('DIV de exibição:', teste);
        // console.log('Conteúdo antes:', teste?.textContent);

        // teste.textContent = 'EM ANEXO - TESTE';

        // console.log('Conteúdo depois:', teste?.textContent);
        // console.log('Textarea:', document.getElementById('atividades').value);

        let mensagem = '<div class="alert alert-success">';
        mensagem += '<strong>PDF processado!</strong><br>';
        mensagem += 'Os campos foram preenchidos. Confira os valores antes de cadastrar.';
        mensagem += '</div>';

        if (data.nao_encontrados && data.nao_encontrados.length > 0) {
            mensagem += '<div class="alert alert-warning">';
            mensagem += '<strong>Campos não encontrados ou que não foram inseridos no documento:</strong><br>';
            mensagem += data.nao_encontrados.join(', ');
            mensagem += '</div>';
        }

        if (data.avisos && data.avisos.length > 0) {
            mensagem += '<div class="alert alert-warning">';
            mensagem += data.avisos.join('<br>');
            mensagem += '</div>';
        }

        resultado.innerHTML = mensagem;

    } catch (erro) {

        resultado.innerHTML =
            '<div class="alert alert-danger">' + erro.message + '</div>';

    } finally {

        botao.disabled = false;
        botao.textContent = 'Extrair dados do PDF';

    }

});
</script>
<?php echo $caminhoFormJS; ?>
