<?php
include('function.php');

if (!isset($_GET['id'])) {
    header('location: index.php');
    exit;
}

view($_GET['id']);
include(HEADER_TEMPLATE);
?>

<div class="page-header">
    <div>
        <span class="eyebrow text-primary"><i class="fa-solid fa-address-card"></i> Detalhes do cadastro</span>
        <h1><?= e($customer['name'] ?? 'Tutor'); ?></h1>
        <p>Visualização dos dados registrados na clínica.</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (is_logged_in()): ?><a href="edit.php?id=<?= e($customer['id'] ?? ''); ?>" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square"></i> Editar
        </a><?php endif; ?>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left"></i> Voltar
        </a>
    </div>
</div>



<div class="row g-4">
    <div class="col-lg-7">
        <div class="detail-card h-100">
            <div class="section-title"><i class="fa-solid fa-user"></i> Dados pessoais</div>
            <div class="row">
                <div class="col-md-7 detail-item">
                    <span class="detail-label">Nome / Razão Social</span>
                    <span class="detail-value"><?= e($customer['name'] ?? '—'); ?></span>
                </div>
                <div class="col-md-5 detail-item">
                    <span class="detail-label">CPF / CNPJ</span>
                    <span class="detail-value"><?= is_logged_in() ? (e($customer['cpf_cnpj'] ?? '—')) : "Restrito"; ?></span>
                </div>
                <div class="col-md-6 detail-item">
                    <span class="detail-label">Data de nascimento</span>
                    <span class="detail-value"><?= is_logged_in() ? (e(formatData($customer['birthdate'] ?? '', 'd/m/Y') ?: '—')) : "Restrito"; ?></span>
                </div>
                <div class="col-md-6 detail-item">
                    <span class="detail-label">Inscrição Estadual</span>
                    <span class="detail-value"><?= is_logged_in() ? (!empty($customer['ie']) ? e(number_format((float)$customer['ie'], 0, ",", ".")) : '—') : "Restrito"; ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="detail-card h-100">
            <div class="section-title"><i class="fa-solid fa-phone"></i> Contato</div>
            <div class="detail-item">
                <span class="detail-label">Telefone</span>
                <span class="detail-value"><?= is_logged_in() ? (e(telefone($customer['phone'] ?? '')) ?: '—') : "Restrito"; ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Celular</span>
                <span class="detail-value"><?= is_logged_in() ? (e(telefone($customer['mobile'] ?? '')) ?: '—') : "Restrito"; ?></span>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="detail-card">
            <div class="section-title"><i class="fa-solid fa-location-dot"></i> Endereço</div>
            <div class="row">
                <div class="col-md-6 detail-item">
                    <span class="detail-label">Endereço</span>
                    <span class="detail-value"><?= is_logged_in() ? (e($customer['address'] ?? '—')) : "Restrito"; ?></span>
                </div>
                <div class="col-md-3 detail-item">
                    <span class="detail-label">Bairro</span>
                    <span class="detail-value"><?= is_logged_in() ? (e($customer['hood'] ?? '—')) : "Restrito"; ?></span>
                </div>
                <div class="col-md-3 detail-item">
                    <span class="detail-label">CEP</span>
                    <span class="detail-value"><?= is_logged_in() ? (e(cep($customer['zip_code'] ?? '')) ?: '—') : "Restrito"; ?></span>
                </div>
                <div class="col-md-6 detail-item">
                    <span class="detail-label">Cidade</span>
                    <span class="detail-value"><?= e($customer['city'] ?? '—'); ?></span>
                </div>
                <div class="col-md-2 detail-item">
                    <span class="detail-label">UF</span>
                    <span class="detail-value"><?= e($customer['state'] ?? '—'); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="detail-card">
            <div class="section-title"><i class="fa-solid fa-clock-rotate-left"></i> Histórico do cadastro</div>
            <div class="row">
                <div class="col-md-6 detail-item">
                    <span class="detail-label">Cadastrado em</span>
                    <span class="detail-value"><?= e(formatData($customer['created'] ?? '', 'd/m/Y - H:i:s') ?: '—'); ?></span>
                </div>
                <div class="col-md-6 detail-item">
                    <span class="detail-label">Última atualização</span>
                    <span class="detail-value"><?= e(formatData($customer['modified'] ?? '', 'd/m/Y - H:i:s') ?: '—'); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include FOOTER_TEMPLATE; ?>
