<?php
require_once __DIR__ . "/function.php";
edit();

include HEADER_TEMPLATE;
?>

<div class="page-header">
    <div>
        <span class="eyebrow text-primary"><i class="fa-solid fa-pen-to-square"></i> Atualização</span>
        <h1>Editar tutor</h1>
        <p>Atualize os dados do cadastro selecionado.</p>
    </div>
</div>

<form action="edit.php?id=<?= e($customer['id'] ?? ''); ?>" method="post" class="form-card">
<?= csrf_field(); ?>

<div class="row g-4">
    <div class="col-12">
        <div class="section-title"><i class="fa-solid fa-user"></i> Dados do tutor</div>
    </div>

    <div class="col-md-7">
        <label for="name" class="form-label">Nome / Razão Social</label>
        <input type="text" class="form-control" id="name" name="customer[name]" value="<?= e($customer['name'] ?? ''); ?>" required>
    </div>

    <div class="col-md-3">
        <label for="cpf_cnpj" class="form-label">CPF / CNPJ</label>
        <input type="text" class="form-control" id="cpf_cnpj" name="customer[cpf_cnpj]" maxlength="14" value="<?= e($customer['cpf_cnpj'] ?? ''); ?>">
    </div>

    <div class="col-md-2">
        <label for="birthdate" class="form-label">Nascimento</label>
        <input type="date" class="form-control" id="birthdate" required name="customer[birthdate]" value="<?= valid_date((string)($customer['birthdate'] ?? '')) ? e($customer['birthdate']) : ''; ?>">
    </div>

    <div class="col-12 mt-2">
        <div class="section-title"><i class="fa-solid fa-location-dot"></i> Endereço</div>
    </div>

    <div class="col-md-6">
        <label for="address" class="form-label">Endereço</label>
        <input type="text" class="form-control" id="address" name="customer[address]" value="<?= e($customer['address'] ?? ''); ?>">
    </div>

    <div class="col-md-3">
        <label for="hood" class="form-label">Bairro</label>
        <input type="text" class="form-control" id="hood" name="customer[hood]" value="<?= e($customer['hood'] ?? ''); ?>">
    </div>

    <div class="col-md-3">
        <label for="zip_code" class="form-label">CEP</label>
        <input type="text" class="form-control" id="zip_code" name="customer[zip_code]" maxlength="8" value="<?= e($customer['zip_code'] ?? ''); ?>">
    </div>

    <div class="col-md-5">
        <label for="city" class="form-label">Município</label>
        <input type="text" class="form-control" id="city" name="customer[city]" value="<?= e($customer['city'] ?? ''); ?>">
    </div>

    <div class="col-md-2">
        <label for="state" class="form-label">UF</label>
        <input type="text" class="form-control" id="state" name="customer[state]" maxlength="2" value="<?= e($customer['state'] ?? ''); ?>">
    </div>

    <div class="col-md-5">
        <label for="ie" class="form-label">Inscrição Estadual</label>
        <input type="text" class="form-control" id="ie" name="customer[ie]" maxlength="15" value="<?= e($customer['ie'] ?? ''); ?>">
    </div>

    <div class="col-12 mt-2">
        <div class="section-title"><i class="fa-solid fa-phone"></i> Contato</div>
    </div>

    <div class="col-md-3">
        <label for="phone" class="form-label">Telefone</label>
        <input type="text" class="form-control" id="phone" name="customer[phone]" maxlength="11" value="<?= e($customer['phone'] ?? ''); ?>">
    </div>

    <div class="col-md-3">
        <label for="mobile" class="form-label">Celular</label>
        <input type="text" class="form-control" id="mobile" name="customer[mobile]" maxlength="11" value="<?= e($customer['mobile'] ?? ''); ?>">
    </div>
</div>

    <div class="action-row">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
        </button>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left"></i> Cancelar
        </a>
    </div>
</form>

<?php include FOOTER_TEMPLATE; ?>
