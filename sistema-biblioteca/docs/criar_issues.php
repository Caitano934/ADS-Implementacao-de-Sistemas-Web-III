<?php
/**
 * Cria no GitHub as issues descritas em BACKLOG.md.
 *
 * Uso (a partir da raiz do projeto):
 *   php docs/criar_issues.php --dry-run   // só mostra o que seria criado
 *   php docs/criar_issues.php             // cria as issues (requer `gh auth login`)
 *   php docs/criar_issues.php --atualizar // corrige corpo e labels das issues 1 a 11 já criadas
 *
 * O repositório padrão é o do README do projeto; troque com --repo=dono/repositorio.
 */

$repoPadrao = 'luilsonvmartins/ADS-Implementacao-de-Sistemas-Web-III';
$repo = $repoPadrao;
$dryRun = false;
$atualizar = false;

foreach (array_slice($argv, 1) as $argumento) {
    if ($argumento === '--dry-run') {
        $dryRun = true;
    } elseif ($argumento === '--atualizar') {
        $atualizar = true;
    } elseif (str_starts_with($argumento, '--repo=')) {
        $repo = substr($argumento, strlen('--repo='));
    } else {
        fwrite(STDERR, "Argumento não reconhecido: {$argumento}\n");
        exit(1);
    }
}

function lerIssues(string $caminho): array
{
    $texto = file_get_contents($caminho);
    if ($texto === false) {
        fwrite(STDERR, "Não foi possível ler {$caminho}\n");
        exit(1);
    }

    $partes = preg_split('/\n## Issue \d+ — /u', $texto);
    array_shift($partes); // descarta o cabeçalho do backlog

    $issues = [];
    foreach ($partes as $parte) {
        $linhas = explode("\n", trim($parte));
        $titulo = trim(array_shift($linhas));
        $corpo = trim(implode("\n", $linhas));
        if (str_ends_with($corpo, '---')) {
            $corpo = trim(substr($corpo, 0, -3));
        }

        $rotulos = [];
        if (preg_match('/\*\*Labels:\*\*\s*(.+?)\s*·/u', $corpo, $m)) {
            preg_match_all('/`([^`]+)`/', $m[1], $encontrados);
            $rotulos = $encontrados[1];
        }

        $issues[] = ['titulo' => $titulo, 'corpo' => $corpo, 'labels' => $rotulos];
    }

    return $issues;
}

function executar(array $comando): string
{
    // Aspas duplas funcionam no cmd.exe do Windows e no shell do Linux.
    $linha = implode(' ', array_map(
        fn ($parte) => '"' . str_replace('"', '\\"', $parte) . '"',
        $comando
    ));
    $saida = [];
    $codigo = 0;
    exec($linha . ' 2>&1', $saida, $codigo);
    if ($codigo !== 0) {
        fwrite(STDERR, implode("\n", $saida) . "\n");
        fwrite(STDERR, "Falha ao executar: {$linha}\n");
        exit(1);
    }
    return trim(implode("\n", $saida));
}

$backlog = __DIR__ . '/BACKLOG.md';
$issues = lerIssues($backlog);
echo count($issues) . " issues encontradas em BACKLOG.md (repo: {$repo})\n";

if ($dryRun) {
    foreach ($issues as $issue) {
        echo '- ' . $issue['titulo'] . '  labels=' . implode(', ', $issue['labels']) . "\n";
    }
    exit(0);
}

$rotulos = [];
foreach ($issues as $issue) {
    foreach ($issue['labels'] as $rotulo) {
        $rotulos[$rotulo] = true;
    }
}
foreach (array_keys($rotulos) as $rotulo) {
    executar(['gh', 'label', 'create', $rotulo, '--repo', $repo, '--force']);
}

foreach ($issues as $indice => $issue) {
    // O corpo vai em arquivo temporário para não quebrar nas quebras de linha.
    $arquivoCorpo = tempnam(sys_get_temp_dir(), 'issue');
    file_put_contents($arquivoCorpo, $issue['corpo']);

    if ($atualizar) {
        $comando = ['gh', 'issue', 'edit', (string) ($indice + 1), '--repo', $repo,
                    '--body-file', $arquivoCorpo];
        foreach ($issue['labels'] as $rotulo) {
            $comando[] = '--add-label';
            $comando[] = $rotulo;
        }
    } else {
        $comando = ['gh', 'issue', 'create', '--repo', $repo,
                    '--title', $issue['titulo'], '--body-file', $arquivoCorpo];
        foreach ($issue['labels'] as $rotulo) {
            $comando[] = '--label';
            $comando[] = $rotulo;
        }
    }
    echo executar($comando) . "\n";
    unlink($arquivoCorpo);
}
