<?php

declare(strict_types=1);
ini_set('log_errors', '1');
ini_set('display_errors', '0');
error_reporting(E_ALL);

register_shutdown_function(function () {
    $erro = error_get_last();

    if ($erro !== null && in_array($erro['type'], [
        E_ERROR,
        E_PARSE,
        E_CORE_ERROR,
        E_COMPILE_ERROR
    ])) {
        error_log('FATAL EXTRATOR PDF: ' . print_r($erro, true));
    }
});

use App\Session\Login;

// ini_set('display_errors', '0');
// ini_set('log_errors', '1');
// error_reporting(E_ALL);
require_once __DIR__ . '/../vendor/autoload.php';

if (!class_exists(\Smalot\PdfParser\Parser::class)) {
    throw new RuntimeException(
        'A biblioteca Smalot PdfParser não foi carregada pelo Composer.'
    );
}

Login::requireLogin();

// Seção onde fica a tabela (usada para evitar pegar "Docentes" de outro lugar)
const SECAO_TABELA = 'Dimens[ãa]o\s+do\s+Projeto\s+Executado';

// Linhas da tabela: chave do JSON => texto exato do rótulo no PDF
const LINHAS_TABELA = [
    'Membros da comunidade externa' => 'Membros da comunidade externa',
    'Discentes' => 'Discentes',
    'Docentes' => 'Docentes',
    'Agentes universitários e Estagiários' => 'Agentes universitários e Estagiários',
];

// Campos de TEXTO (fora da tabela numérica), em qualquer parte do documento.
//   chave do JSON => [ 'rotulo' => texto que vem antes do valor,
//                      'ate'    => regex que marca onde o valor TERMINA ]
// Se a palavra do rótulo aparece em outros lugares (ex.: "Campus" no cabeçalho), inclua o número do item: '5. Campus:'
// Dicas para 'ate':  \R = fim da linha | \n\s*2\.\s = início do item "2." | \n\s*\* = linha que começa com *
const CAMPOS_TEXTO = [
    'Título da Proposta' => ['rotulo' => 'Título da Proposta',         'ate' => '\n\s*2\.\s'],
    'Coordenador(a)' => ['rotulo' => 'Coordenador(a)*',            'ate' => '\R'],
    'Colegiado/Setor' => ['rotulo' => 'Colegiado de Curso*/ Setor', 'ate' => '\n\s*\*'],
    'Campus' => ['rotulo' => '5. Campus:',                 'ate' => '\R'],
    'E-mail' => ['rotulo' => 'E-mail',                     'ate' => '\s'],
];

// Célula da tabela existe mas está vazia no PDF (ex.: "Agentes universitários")?
// Valor a usar nesse caso. Use null para devolver null em vez de um número.
const VALOR_CELULA_VAZIA = '0';

// Linha usada só para conferir a soma (não entra no JSON). Use null para desligar.
const LINHA_TOTAL = 'Total de participantes';

const MAX_MB = 50;

/* ============================================================
 *  EXTRAÇÃO DE TEXTO (retorna array: uma string por página)
 * ============================================================ */

function extrairPaginas(string $arquivo): array
{
    // 1) pdftotext (Poppler) – melhor opção
    $win = stripos(PHP_OS, 'WIN') === 0;
    $bin = trim((string) @shell_exec($win ? 'where pdftotext 2>NUL' : 'command -v pdftotext 2>/dev/null'));
    if ($bin !== '') {
        $bin = strtok($bin, "\r\n");
        $cmd = escapeshellarg($bin).' -layout -enc UTF-8 '.escapeshellarg($arquivo).' -';
        $out = shell_exec($cmd);
        if (is_string($out) && trim($out) !== '') {
            $paginas = explode("\f", $out);
            if (trim((string) end($paginas)) === '') {
                array_pop($paginas); // pdftotext termina com um \f sobrando
            }

            return $paginas;
        }
    }

    // 2) smalot/pdfparser (já carregado pelo Composer)
    $pdf = (new \Smalot\PdfParser\Parser())->parseFile($arquivo);

    $paginas = [];

    foreach ($pdf->getPages() as $p) {
        $paginas[] = $p->getText();
    }

    if (trim(implode('', $paginas)) !== '') {
        return $paginas;
    }

    throw new RuntimeException('Não foi possível ler texto do PDF. Instale o "pdftotext" (poppler-utils) ou rode "composer require smalot/pdfparser". Se o PDF for escaneado, é necessário OCR.');
}

/* ============================================================
 *  PARSER DOS CAMPOS
 * ============================================================ */

function rotuloRegex(string $rotulo): string
{
    // Aceita espaços/quebras variáveis entre as palavras
    $palavras = preg_split('/\s+/u', trim($rotulo));
    $partes = [];
    foreach ($palavras as $p) {
        $partes[] = preg_quote($p, '/');
    }

    return implode('\s+', $partes);
}

/**
 * Lê o valor que vem logo depois de um rótulo.
 * Retorna: string com dígitos | '' (rótulo achado, célula vazia) | null (rótulo não achado).
 */
function valorAposRotulo(string $trecho, string $rotulo): ?string
{
    if (!preg_match('/'.rotuloRegex($rotulo).'/iu', $trecho, $m, PREG_OFFSET_CAPTURE)) {
        return null;
    }
    $resto = substr($trecho, $m[0][1] + strlen($m[0][0]));

    // Valor na mesma linha: "Discentes   02"  /  "Discentes | 02"
    if (preg_match('/^[ \t|:]*(\d+)(?![\p{L}\d])/u', $resto, $v)) {
        return $v[1];
    }
    // Valor sozinho na linha seguinte (alguns extratores quebram a célula)
    if (preg_match('/^[ \t|:]*\R\s*(\d+)[ \t]*(?:\R|$)/u', $resto, $v)) {
        return $v[1];
    }

    return ''; // rótulo existe, mas sem número (célula vazia)
}

/** Captura texto (várias linhas) entre o rótulo e o marcador de fim. Retorna null se não achar. */
function valorTexto(string $texto, string $rotulo, string $ate): ?string
{
    $re = '/'.rotuloRegex($rotulo).'[ \t:]*(.{1,800}?)(?='.$ate.')/isu';
    if (!preg_match($re, $texto, $m)) {
        return null;
    }
    $v = trim(preg_replace('/\s+/u', ' ', $m[1]));

    return $v === '' ? null : $v;
}


/**
 * Captura o conteúdo entre dois títulos de seção.
 */
function capturarSecao(string $texto, string $inicio, string $fim): ?string
{
    $re = '/' . $inicio . '(.*?)' . $fim . '/isu';

    if (preg_match($re, $texto, $m)) {
        return trim($m[1]);
    }

    return null;
}

/**
 * Captura um valor numérico associado a um rótulo,
 * aceitando variações de espaços, dois-pontos e quebras de linha.
 */
function capturarNumero(string $texto, array $rotulos): ?string
{
    foreach ($rotulos as $rotulo) {
        $re = '/' . $rotulo . '\s*[:|*]?\s*(\d+)/iu';

        if (preg_match($re, $texto, $m)) {
            return $m[1];
        }
    }

    return null;
}


function capturarNumeroTabela(string $texto, array $rotulos): ?string
{
    // 1. Primeira tentativa: formato original, preservando espaços.
    $textoNormalizado = preg_replace('/[\s\p{Z}]+/u', ' ', $texto);

    foreach ($rotulos as $rotulo) {
        $rotuloNormalizado = preg_replace(
            '/[\s\p{Z}]+/u',
            ' ',
            trim($rotulo)
        );

        $re = '/' . preg_quote($rotuloNormalizado, '/') .
            '\s*[:|]?\s*(\d+(?:[.,]\d{3})*)/iu';

        if (preg_match($re, $textoNormalizado, $m)) {
            return preg_replace('/\D/u', '', $m[1]);
        }
    }

    // 2. Segunda tentativa: aceita rótulos com ou sem espaços.
    // Preserva os espaços existentes depois do valor.
    foreach ($rotulos as $rotulo) {
        $partes = preg_split('/[\s\p{Z}]+/u', trim($rotulo));

        $partesEscapadas = array_map(
            function ($parte) {
                return preg_quote($parte, '/');
            },
            $partes
        );

        $rotuloFlexivel = implode('[\s\p{Z}]*', $partesEscapadas);

        $re = '/' . $rotuloFlexivel .
            '\s*[:|]?\s*(\d+)(?=\s|$|[^\d])/iu';

        if (preg_match($re, $texto, $m)) {
            return $m[1];
        }
    }

    return null;
}


/**
 * Captura um texto entre rótulos de início e fim.
 */
function capturarTextoEntre(
    string $texto,
    array $rotulosInicio,
    array $rotulosFim
): ?string {
    foreach ($rotulosInicio as $inicio) {
        foreach ($rotulosFim as $fim) {
            $re = '/' . $inicio . '\s*(.*?)\s*(?=' . $fim . ')/isu';

            if (preg_match($re, $texto, $m)) {
                $valor = trim(preg_replace('/\s+/u', ' ', $m[1]));

                if ($valor !== '') {
                    return $valor;
                }
            }
        }
    }

    return null;
}

function normalizarDataRelatorio(string $data): ?string
{
    $data = mb_strtolower(trim($data), 'UTF-8');

    // Formato 16/06/2025, 16-06-2025 ou 16.06.2025
    if (preg_match('/^(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})$/', $data, $m)) {
        $dia = (int) $m[1];
        $mes = (int) $m[2];
        $ano = (int) $m[3];
    } else {
        // Formato 16 de junho de 2025 ou 16 junho 2025
        $meses = [
            'janeiro' => 1,
            'fevereiro' => 2,
            'março' => 3,
            'marco' => 3,
            'abril' => 4,
            'maio' => 5,
            'junho' => 6,
            'julho' => 7,
            'agosto' => 8,
            'setembro' => 9,
            'outubro' => 10,
            'novembro' => 11,
            'dezembro' => 12
        ];

        if (preg_match(
            '/^(\d{1,2})\s*(?:de\s+)?([a-zç]+)\s*(?:de\s+)?(\d{4})$/iu',
            $data,
            $m
        )) {
            $dia = (int) $m[1];
            $mesNome = mb_strtolower($m[2], 'UTF-8');
            $ano = (int) $m[3];

            if (!isset($meses[$mesNome])) {
                return null;
            }

            $mes = $meses[$mesNome];
        } else {
            return null;
        }
    }

    if (!checkdate($mes, $dia, $ano)) {
        return null;
    }

    return sprintf('%04d-%02d-%02d', $ano, $mes, $dia);
}

function capturarPeriodoRenovacao(string $texto): array
{
    $resultado = [
        'periodo_renov_ini' => null,
        'periodo_renov_fim' => null
    ];

    $texto = preg_replace('/[\s\p{Z}]+/u', ' ', $texto);
    $meses = 'janeiro|fevereiro|março|marco|abril|maio|junho|julho|agosto|setembro|outubro|novembro|dezembro';
    $data = '(?:\d{1,2}[\/\-.]\d{1,2}[\/\-.]\d{4}|\d{1,2}\s*(?:de\s+)?(?:' . $meses . ')\s*(?:de\s+)?\d{4})';
    $re = '/(' . $data . ')\s*(?:até|a|à)\s*(' . $data . ')/iu';

    preg_match_all($re, $texto, $matches, PREG_OFFSET_CAPTURE);

    $melhorPontuacao = 0;
    $melhorPeriodo = null;

    foreach ($matches[0] as $i => $intervalo) {
        $posicao = $intervalo[1];

        $contexto = mb_substr(
            $texto,
            max(0, $posicao - 180),
            mb_strlen($intervalo[0]) + 360,
            'UTF-8'
        );

        $contexto = mb_strtolower($contexto, 'UTF-8');

        $pontuacao = 0;

        if (preg_match('/renovaç|renovar|renovado/iu', $contexto)) {
            $pontuacao += 5;
        }

        if (preg_match('/prorrogaç|prorrogar|prorrogado/iu', $contexto)) {
            $pontuacao += 5;
        }

        if (preg_match('/vigência|vigencia/iu', $contexto)) {
            $pontuacao += 3;
        }

        if (preg_match('/por mais\s+\w+\s+anos/iu', $contexto)) {
            $pontuacao += 4;
        }

        if (preg_match('/período|periodo/iu', $contexto)) {
            $pontuacao += 1;
        }

        if ($pontuacao > $melhorPontuacao) {

            $dataInicio = normalizarDataRelatorio($matches[1][$i][0]);
            $dataFim = normalizarDataRelatorio($matches[2][$i][0]);

            if ($dataInicio && $dataFim) {

                $melhorPontuacao = $pontuacao;

                $melhorPeriodo = [
                    'periodo_renov_ini' => $dataInicio,
                    'periodo_renov_fim' => $dataFim
                ];
            }
        }
    }

    if ($melhorPeriodo !== null) {
        $resultado = $melhorPeriodo;
    }

    return $resultado;
}

function capturarPeriodoProrrogacao(string $texto): ?string
{
    $texto = preg_replace('/[\s\p{Z}]+/u', ' ', $texto);

    $re = '/Prorroga[çc][ãa]o\s*:\s*'
        . '(\d{1,2}[\/.-]\d{1,2}[\/.-]\d{4})\s*'
        . '(?:a|até)\s*'
        . '(\d{1,2}[\/.-]\d{1,2}[\/.-]\d{4})/iu';

    if (preg_match($re, $texto, $m)) {
        return normalizarDataRelatorio($m[2]);
    }

    return null;
}

function capturarVisitasTecnicas(string $texto): ?int
{
    // Procura somente na seção 11 - Atividades executadas.
    $reSecao = '/11\.\s*Atividades executadas(.*?)(?=12\.\s*Atividades a serem desenvolvidas)/isu';

    if (!preg_match($reSecao, $texto, $matches)) {
        return null;
    }

    $secao = $matches[1];

    // Conta atividades identificadas como visita técnica.
    preg_match_all(
        '/\bvisitas?\s+t[eé]cnicas?\b/iu',
        $secao,
        $visitas
    );

    return count($visitas[0]);
}

function extrairCampos(array $paginas): array
{
    $texto = implode("\n", $paginas);

    $texto = preg_replace(
        '/[ \t\x{00A0}]+/u',
        ' ',
        $texto
    );

    $resultado = [];
    $faltando = [];
    $avisos = [];


    $dataProrrogacao = capturarPeriodoProrrogacao($texto);

    if ($dataProrrogacao !== null) {

        $resultado['periodo_prorroga_fim'] = $dataProrrogacao;

    } else {

        $datasRenovacao = capturarPeriodoRenovacao($texto);

        foreach ($datasRenovacao as $campo => $valor) {
            if ($valor !== null) {
                $resultado[$campo] = $valor;
            } else {
                $faltando[] = 'Data de Renovação da proposta';
            }
        }
    }

    /*
    *  VISITAS TÉCNICAS
    */

    $visitasTecnicas = capturarVisitasTecnicas($texto);

    if ($visitasTecnicas !== null) {
        $resultado['visita_tec_qtd'] = $visitasTecnicas;
    } else {
        $faltando[] = 'Quantidade de visitas técnicas';
    }

    // Campos textuais: conteúdo disponível no PDF anexado.
    $resultado['atividades'] = 'Em anexo';
    $resultado['rel_tec_cien_executado'] = 'Em anexo';
    $resultado['divulgacao'] = 'Em anexo';

    // Campo exclusivo da prorrogação.
    if (preg_match(
        '/12\.\s*Atividades\s+a\s+serem\s+desenvolvidas\s+no\s+pr[oó]ximo\s+per[ií]odo/iu',
        $texto
    )) {
        $resultado['atvd_prox_per'] = 'Em anexo';
    } else {
        $faltando[] = 'Descritivo das atividades a serem desenvolvidas no próximo período';
    }

    /*
    * CARGA HORÁRIA
    *
    * Formatos:
    * Carga Horária semanal executada: 10 horas
    * Carga Horária semanal executada*: 8 horas
    *
    * Ou:
    * 6. Carga Horária Executada
    * Semanal: 5 Total: 40
    */

    $chSemanal = null;
    $chTotal = null;

    // Formato com carga semanal e totalização na mesma frase.
    if (preg_match(
        '/Carga\s*Hor[áa]ria\s*semanal\s*executada\s*\*?\s*:\s*(\d+)\s*horas?\s*semanais?.*?totalizando\s*(\d+)\s*horas?/iu',
        $texto,
        $matches
    )) {
        $chSemanal = (int) $matches[1];
        // $chTotal = (int) $matches[2];
    }

    // Captura carga semanal mesmo quando não existe totalização.
    if ($chSemanal === null && preg_match(
        '/Carga\s*Hor[áa]ria\s*semanal\s*executada\s*\*?\s*[:|]?\s*(\d+)/iu',
        $texto,
        $matches
    )) {
        $chSemanal = (int) $matches[1];
    }

    // Fallback para os formatos antigos.
    if ($chSemanal === null) {
        $chSemanal = capturarNumero(
            $texto,
            [
                'Carga\s*Hor[áa]ria\s*semanal\s*executada',
                'Semanal'
            ]
        );
    }

    // if ($chTotal === null) {
    //     $chTotal = capturarNumero(
    //         $texto,
    //         [
    //             'Carga\s*Hor[áa]ria\s*total\s*executada',
    //             'Total'
    //         ]
    //     );
    // }

    if ($chSemanal !== null) {
        $resultado['Carga horária semanal executada'] = $chSemanal;
    } else {
        $faltando[] = 'Carga horária semanal executada';
    }

    // if ($chTotal !== null) {
    //     $resultado['Carga horária total executada'] = $chTotal;
    // } else {
    //     $faltando[] = 'Carga horária total executada';
    // }
    
    /*
    * DIMENSÃO DO PROJETO EXECUTADO
    *
    * O pdftotext pode concatenar os rótulos e valores
    * de duas células na mesma linha.
    */

    $externos = capturarNumeroTabela(
        $texto,
        ['Membros da comunidade externa',
        'Membros da comunidade externa / egressos']
    );

    $docentes = capturarNumeroTabela(
        $texto,
        ['Docentes']
    );

    $discentes = capturarNumeroTabela(
        $texto,
        ['Discentes']
    );

    $agentes = capturarNumeroTabela(
        $texto,
        [
            'Agentes universitários Estagiários',
            'Agentes universitários e Estagiários'
        ]
    );
    // var_dump($agentes);
    // exit;

    $participantes = [
        'Membros da comunidade externa' => $externos,
        'Docentes' => $docentes,
        'Discentes' => $discentes,
        'Agentes universitários e Estagiários' => $agentes
    ];

    foreach ($participantes as $chave => $valor) {
        if ($valor !== null) {
            $resultado[$chave] = $valor;
        } else {
            $faltando[] = $chave;
        }
    }


    /*
     * PROTOCOLO
     */

    if (preg_match(
        '/\b\d{2}\.\d{3}\.\d{3}-\d\b/',
        $texto,
        $m
    )) {
        $resultado['Protocolo'] = $m[0];
    }

    /*
     * NÚMERO/ANO
     */

    if (preg_match(
        '/N[º°]?\s*\/\s*Ano\s*[-:]?\s*(\d{4,})\s*\/\s*(\d{4})/iu',
        $texto,
        $m
    )) {
        $resultado['Número/Ano'] = $m[1] . '/' . $m[2];
    }

    return [
        'dados' => $resultado,
        'nao_encontrados' => array_values(array_unique($faltando)),
        'avisos' => $avisos
    ];
}


/* ============================================================
 *  ENDPOINT (POST com arquivo)
 * ============================================================ */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    try {
        error_log('PDF: início do processamento');

        if (empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            throw new RuntimeException(
                'O arquivo excede o post_max_size do PHP (' . ini_get('post_max_size') . ').'
            );
        }

        if (!isset($_FILES['pdf'])) {
            throw new RuntimeException('Nenhum arquivo recebido.');
        }

        $f = $_FILES['pdf'];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'Falha no upload (código ' . $f['error'] . ').'
            );
        }

        if (empty($f['tmp_name']) || !is_uploaded_file($f['tmp_name'])) {
            throw new RuntimeException(
                'O upload chegou sem um arquivo temporário válido.'
            );
        }

        $cabecalho = file_get_contents($f['tmp_name'], false, null, 0, 5);

        if ($cabecalho !== '%PDF-') {
            throw new RuntimeException('O arquivo enviado não é um PDF válido.');
        }

        $paginas = extrairPaginas($f['tmp_name']);
        error_log('PDF: texto extraído');

        $r = extrairCampos($paginas);
        error_log('PDF: campos extraídos');

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $nomeRand = md5(uniqid('', true)) . '.' . $ext;

        $destino = __DIR__ . '/../upload/uploads/' . $nomeRand;

        if (!move_uploaded_file($f['tmp_name'], $destino)) {
            throw new RuntimeException(
                'Não foi possível guardar o PDF temporariamente.'
            );
        }

        $_SESSION['pdf_relatorio_pendente'] = [
            'nome_orig' => $f['name'],
            'nome_rand' => $nomeRand,
            'size' => $f['size'],
            'tipo' => $f['type'],
        ];

        $resp = ['ok' => true, 'paginas' => count($paginas)] + $r;

        if (!empty($_POST['debug'])) {
            $resp['texto'] = implode("\n\n=== PÁGINA ===\n\n", $paginas);
        }

        echo json_encode($resp, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    } catch (Throwable $e) {

        error_log('Erro extrator PDF: ' . $e->getMessage());
        error_log($e->getTraceAsString());

        http_response_code(400);

        echo json_encode([
            'ok' => false,
            'erro' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    } 

    exit;
    }
?>
