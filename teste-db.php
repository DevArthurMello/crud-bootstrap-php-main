<?php

header('Content-Type: text/plain; charset=utf-8');

try {
    require_once __DIR__ . '/config.php';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli(
        DB_HOST,
        DB_USER,
        DB_PASSWORD,
        DB_NAME,
        DB_PORT
    );

    $conn->set_charset('utf8mb4');

    echo "Conexão realizada com sucesso!\n\n";

    $tabelas = ['customers', 'animais', 'usuarios'];

    foreach ($tabelas as $tabela) {

        try {
            $conn->query("SELECT COUNT(*) FROM `$tabela`");

            echo "Tabela $tabela: OK\n";

        } catch (Throwable $e) {

            echo "Tabela $tabela: ERRO ";
            echo $e->getCode() . "\n";
        }
    }

    $conn->close();

} catch (Throwable $e) {

    echo "Falha na conexão ou configuração.\n";
    echo "Código do erro: " . $e->getCode();
}