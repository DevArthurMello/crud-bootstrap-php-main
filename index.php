<?php
require_once __DIR__.'/config.php';

$erro = null;
$totalTutores = 0;

try {
    $linha = db_query('SELECT COUNT(*) AS total FROM customers')[0] ?? [];
    $totalTutores = (int)($linha['total'] ?? 0);
} catch (Throwable $e) {
    error_log($e->getMessage()); $erro = "Verifique a configuração do banco e a importação do SQL.";
}


include HEADER_TEMPLATE;
?>

<section class="hero-dashboard">
    <div class="hero-copy">
        <span class="eyebrow"><i class="fa-solid fa-paw"></i> Gestão veterinária</span>
        <h1>Bem-vindo ao <span>VetCare</span></h1>
        <p>Organize os cadastros da clínica em um só lugar, com um painel simples, moderno e acolhedor.</p>
        <div class="hero-actions">
            <?php if (is_logged_in()): ?><a href="customers/add.php" class="btn btn-primary btn-lg">
                <i class="fa-solid fa-user-plus"></i>
                Cadastrar tutor
            </a><?php else: ?><a href="inc/login.php" class="btn btn-primary btn-lg">Entrar no sistema</a><?php endif; ?>
            <a href="customers/index.php" class="btn btn-outline-primary btn-lg">
                <i class="fa-solid fa-users"></i>
                Ver tutores
            </a>
        </div>
    </div>

    <div class="hero-illustration" aria-hidden="true">
        <div class="paw-orbit paw-orbit-1"><i class="fa-solid fa-paw"></i></div>
        <div class="paw-orbit paw-orbit-2"><i class="fa-solid fa-dog"></i></div>
        <div class="paw-orbit paw-orbit-3"><i class="fa-solid fa-cat"></i></div>
        <div class="hero-paw"><i class="fa-solid fa-paw"></i></div>
    </div>
</section>

<?php if (!$erro): ?>
    <section class="dashboard-grid mt-4">
        <article class="dashboard-card dashboard-card-accent">
            <div class="card-icon"><i class="fa-solid fa-users"></i></div>
            <div>
                <span class="card-label">Tutores cadastrados</span>
                <strong class="card-number"><?= $totalTutores; ?></strong>
                <p>Cadastros disponíveis no sistema.</p>
            </div>
            <a href="customers/index.php" class="stretched-link" aria-label="Abrir tutores cadastrados"></a>
        </article>

        <?php if (is_logged_in()): ?><article class="dashboard-card">
            <div class="card-icon secondary"><i class="fa-solid fa-user-plus"></i></div>
            <div>
                <span class="card-label">Novo cadastro</span>
                <strong class="card-title">Adicionar tutor</strong>
                <p>Inclua os dados do responsável pelo animal.</p>
            </div>
            <a href="customers/add.php" class="stretched-link" aria-label="Adicionar novo tutor"></a>
        </article><?php endif; ?>

        <article class="dashboard-card">
            <div class="card-icon warm"><i class="fa-solid fa-heart"></i></div>
            <div>
                <span class="card-label">Atendimento</span>
                <strong class="card-title">Cuidado em primeiro lugar</strong>
                <p>Uma interface pensada para a rotina de uma clínica veterinária.</p>
            </div>
        </article>
        <article class="dashboard-card"><div class="card-icon secondary"><i class="fa-solid fa-paw"></i></div><div><span class="card-label">Pacientes</span><strong class="card-title">Animais</strong><p>Consulte os pacientes da clínica.</p></div><a href="animais/index.php" class="stretched-link" aria-label="Animais"></a></article>
        <?php if (is_admin()): ?><article class="dashboard-card"><div class="card-icon"><i class="fa-solid fa-user-lock"></i></div><div><span class="card-label">Administração</span><strong class="card-title">Usuários</strong><p>Gerencie contas e permissões.</p></div><a href="usuarios/index.php" class="stretched-link" aria-label="Usuários"></a></article><?php endif; ?>
    </section>

    <section class="quick-panel mt-4">
        <div>
            <span class="eyebrow">Acesso rápido</span>
            <h2>Cadastros da clínica</h2>
            <p>Use os atalhos abaixo para consultar ou cadastrar responsáveis pelos pacientes.</p>
        </div>
        <a href="customers/index.php" class="quick-link">
            <i class="fa-solid fa-arrow-right"></i>
            Gerenciar tutores
        </a>
    </section>
<?php else: ?>
    <div class="alert alert-danger custom-alert mt-4" role="alert">
        <div class="alert-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div>
            <strong>Não foi possível conectar ao banco de dados.</strong>
            <div class="small mt-1"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
    </div>
<?php endif; ?>

<?php include FOOTER_TEMPLATE; ?>
