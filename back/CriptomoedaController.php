
<?php

function listarCriptomoedas($pdo) {

    $sql = "SELECT
                c.id,
                c.nome,
                c.simbolo,
                h.valor_atual AS preco
            FROM criptomoedas c
            LEFT JOIN historico_precos h
            ON h.id = (
                SELECT h2.id
                FROM historico_precos h2
                WHERE h2.criptomoeda_id = c.id
                ORDER BY h2.data_hora DESC, h2.id DESC
                LIMIT 1
            )
            ORDER BY c.nome";

    $consulta = $pdo->query($sql);

    echo json_encode($consulta->fetchAll());
}
