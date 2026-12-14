<?php

require '../vendor/autoload.php';

use App\Entity\Arquivo;

use App\Entity\Professor;
use App\Entity\Projeto;
use App\Entity\Relatorio;
use App\Session\Login;

// Obriga o usuário a estar logado
Login::requireLogin();
$user = Login::getUsuarioLogado();

function tratarValorVazio($valor)
{
  if ($valor === null || trim((string)$valor) === '') {
    return null;
  }

  return $valor;
}


function tratarValorNumerico($valor)
{
  if ($valor === null || trim((string)$valor) === '') {
    return 0;
  }

  return (int) $valor;
}

function getRegras($tf)
{
  $regrasAutomaticas = [
    'fi' => 'f1b0c54e-ed60-11f0-a859-a2d189f30665',
    're' => 'aed1864d-6703-11f1-9242-867647c76708',
    'pr' => 'e0f55c3f-6705-11f1-9242-867647c76708'
  ];

  return [
    'id' => $regrasAutomaticas[$tf]
  ];
}

$t = $_GET['t'];
$id = $_GET['i'];
$tf = $_GET['f'];

if ($t != 2) {
    header('location: index.php?status=error');
    exit;
}

$obProjeto = Projeto::getProjetoLast($id);

$obProjeto = Projeto::getProjeto($id, $obProjeto->ver);
$obProfessor = (object) Professor::getProfessor($obProjeto->id_prof);

if ($obProfessor->tipo == 'pf') {
  $cursosetor = $obProfessor->colegiado;
} else {
  $cursosetor = $obProfessor->campus;
}

// echo '<pre>';
// print_r($cursosetor);
// echo '</pre>';
// exit;

$relatorio = new Relatorio();
$regra = getRegras($tf);


// VALIDAÇÃO DO POST
if (isset($_POST['valida'])) {
  $relatorio->idproj = $obProjeto->id;
  $relatorio->tipo = $tf;
  $relatorio->regra = $regra['id'];

  $relatorio->para_avaliar = null;

  if ($tf == 're') {
    $relatorio->periodo_renov_ini = tratarValorVazio($_POST['periodo_renov_ini'] ?? null);
    $relatorio->periodo_renov_fim = tratarValorVazio($_POST['periodo_renov_fim'] ?? null);
  }

  if ($tf == 'pr') {
    $relatorio->periodo_prorroga_fim = tratarValorVazio($_POST['periodo_prorroga_fim'] ?? null);
    $relatorio->atvd_prox_per = $_POST['atvd_prox_per'] ?? '';
  }

  $relatorio->ch_semanal = tratarValorNumerico($_POST['ch_semanal'] ?? null);
  $relatorio->dim_mem_com_ex = tratarValorNumerico($_POST['dim_mem_com_ex'] ?? null);
  $relatorio->dim_disc = tratarValorNumerico($_POST['dim_disc'] ?? null);
  $relatorio->dim_doce = tratarValorNumerico($_POST['dim_doce'] ?? null);

  $relatorio->dim_agent_estag = tratarValorNumerico($_POST['dim_agent_estag'] ?? null);
  $relatorio->atividades = tratarValorVazio($_POST['atividades'] ?? null);

  $relatorio->rel_tec_cien_executado = $_POST['rel_tec_cien_executado'];
  $relatorio->divulgacao = $_POST['divulgacao'];
  $relatorio->visita_tec_qtd = tratarValorNumerico($_POST['visita_tec_qtd'] ?? null);

  $idprjP = $relatorio->cadastrarByDEC();

  $anexosJS = json_decode($_POST['anexosJS']);

  // Adiciona o pdf usado na extração aos anexos do relatório
  if (!empty($_SESSION['pdf_relatorio_pendente'])) {
    $pdf = $_SESSION['pdf_relatorio_pendente'];
    $pdf = $_SESSION['pdf_relatorio_pendente'] ?? null;

    if ($pdf) {
      $arquivo = new Arquivo();

      $arquivo->nome_orig = $pdf['nome_orig'];
      $arquivo->nome_rand = $pdf['nome_rand'];
      $arquivo->size = $pdf['size'];
      $arquivo->tipo = $pdf['tipo'];
      $arquivo->error = 0;
      $arquivo->tabela = 'relatorios';
      $arquivo->id_tab = $idprjP;
      $arquivo->user = $obProjeto->user;

      // var_dump($arquivo->cadastrar());
      // exit;
    }

    $caminhoPdf = __DIR__ . '/../upload/uploads/' . $pdf['nome_rand'];

    if (file_exists($caminhoPdf)) {

      $arquivo = new Arquivo();
      $arquivo->nome_orig = $pdf['nome_orig'];
      $arquivo->nome_rand = $pdf['nome_rand'];
      $arquivo->size = $pdf['size'];
      $arquivo->tipo = $pdf['tipo'];
      $arquivo->error = 0;


      $arquivo->tabela = 'relatorios';
      $arquivo->id_tab = $idprjP;
      $arquivo->user = $obProjeto->user;

      $arquivo->cadastrar();

      unset($_SESSION['pdf_relatorio_pendente']);

    } else {
      error_log('PDF de origem não encontrado: ' . $caminhoPdf);
    }
  }



  foreach ($anexosJS as &$anx) {
    $dados = Arquivo::getArquivo($anx);
    $dados->tabela = 'relatorios';
    $dados->id_tab = $idprjP;
    $dados->user = $obProjeto->user;
    $dados->atualizar();
  }

  $retorno = $_GET['retorno'] ?? '../propostas/projetos_all.php';

  $retorno .= (strpos($retorno, '?') !== false ? '&' : '?') . 'status=relatorio_criado';

  header('Location: '.$retorno);
  exit;
} 

$anex = '';
$editar = '';
$msgSolicitacoAlteracao = '';

// // tem q puxar isso aq dos pdfs
// $relatorio->ch_semanal = tratarValorNumerico($_POST['ch_semanal'] ?? null);
// $relatorio->dim_mem_com_ex = tratarValorNumerico($_POST['dim_mem_com_ex'] ?? null);
// $relatorio->dim_disc = tratarValorNumerico($_POST['dim_disc'] ?? null);
// $relatorio->dim_doce = tratarValorNumerico($_POST['dim_doce'] ?? null);
// $relatorio->dim_agent_estag = tratarValorNumerico($_POST['dim_agent_estag'] ?? null);
// $relatorio->atividades = tratarValorNumerico($_POST['atividades'] ?? null);
// $relatorio->visita_tec_qtd = tratarValorNumerico($_POST['visita_tec_qtd'] ?? null);

include '../includes/header.php';

include __DIR__.'/includes/formFinal.php';

include '../includes/footer.php';
