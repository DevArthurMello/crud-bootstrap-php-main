<?php
include "function.php";
index();
include HEADER_TEMPLATE;
?>

<div class="page-header">
    <div>
        <span class="eyebrow text-primary"><i class="fa-solid fa-address-book"></i> Cadastro da clínica</span>
        <h1>Tutores</h1>
        <p>Consulte e gerencie os responsáveis pelos pacientes.</p>
    </div>
    <?php if (is_logged_in()): ?><a href="add.php" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i> Novo tutor
    </a><?php endif; ?>
</div>



<div class="table-card">
    <?php if (!empty($customers)): ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tutor</th>
                        <th>Documento</th>
                        <th>Cidade</th>
                        <th>Celular</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar">
                                        <?= e(preg_match('/^./u', trim($item['name'] ?? 'T'), $initial) ? strtoupper($initial[0]) : 'T'); ?>
                                    </div>
                                    <div>
                                        <strong><?= e($item['name'] ?? 'Sem nome'); ?></strong>
                                        <div class="small text-secondary">Cadastro #<?= e($item['id'] ?? ''); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= is_logged_in() ? e($item['cpf_cnpj'] ?? '—') : 'Restrito'; ?></td>
                            <td><?= e($item['city'] ?? '—'); ?>/<?= e($item['state'] ?? ''); ?></td>
                            <td><?= is_logged_in() ? e(telefone($item['mobile'] ?? $item['phone'] ?? '')) : 'Restrito'; ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="view.php?id=<?= e($item['id']); ?>" class="btn btn-sm btn-outline-primary" title="Visualizar">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <?php if (is_logged_in()): ?><a href="edit.php?id=<?= e($item['id']); ?>" class="btn btn-sm btn-outline-secondary" title="Editar">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#delete-modal" data-customer="<?= e($item['id']); ?>" title="Excluir">
                                        <i class="fa-solid fa-trash"></i>
                                    </button><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-paw"></i></div>
            <h3 class="h5">Nenhum tutor cadastrado</h3>
            <p>Comece adicionando o primeiro responsável pelo atendimento.</p>
            <?php if (is_logged_in()): ?><a href="add.php" class="btn btn-primary">
                <i class="fa-solid fa-user-plus"></i> Cadastrar primeiro tutor
            </a><?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php if (is_logged_in()) include __DIR__."/modal.php"; ?>
<?php include FOOTER_TEMPLATE; ?>
