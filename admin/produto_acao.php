<?php
// Ações POST: ativar/desativar e excluir produto
require_once __DIR__ . '/../config/helpers.php';
exigir_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirecionar('admin/produtos.php'); }
csrf_validar();
$id = (int)($_POST['id'] ?? 0);

if (($_POST['acao'] ?? '') === 'alternar') {
    db()->prepare('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
    flash('success', 'Status do produto atualizado.');
} elseif (($_POST['acao'] ?? '') === 'excluir') {
    try {
        db()->prepare('DELETE FROM produtos WHERE id = ?')->execute([$id]);
        flash('success', 'Produto excluído.');
    } catch (PDOException $e) {
        // Produto já vendido não pode ser apagado (integridade do histórico)
        flash('warning', 'Este produto já tem vendas registradas e não pode ser excluído. Use "Desativar".');
    }
}
redirecionar('admin/produtos.php');
