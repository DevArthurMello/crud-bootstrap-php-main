<?php require_once __DIR__."/../config.php"; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VetCare | Gestão Veterinária</title>
    <meta name="description" content="Sistema de gestão para clínica veterinária.">
    <meta name="keywords" content="veterinária, clínica veterinária, tutores, pacientes, gestão">

    <link rel="stylesheet" href="<?php echo BASEURL; ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASEURL; ?>css/style.css">
    <?php if (is_file(ABSPATH."css/all.min.css")): ?>
    <link rel="stylesheet" href="<?= BASEURL ?>css/all.min.css">
    <?php else: ?><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><?php endif; ?>
</head>

<body>
    <nav class="navbar navbar-expand-lg app-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand brand" href="<?php echo BASEURL; ?>">
                <span class="brand-mark"><i class="fa-solid fa-paw"></i></span>
                <span>
                    <strong>VetCare</strong>
                    <small>Gestão Veterinária</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVetCare"
                aria-controls="navbarVetCare" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarVetCare">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASEURL; ?>index.php">
                            <i class="fa-solid fa-house"></i> Início
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-users"></i> Tutores
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0">
                            <li>
                                <a class="dropdown-item" href="<?php echo BASEURL; ?>customers/index.php">
                                    <i class="fa-solid fa-address-book"></i> Gerenciar tutores
                                </a>
                            </li>
                            <?php if (is_logged_in()): ?><li>
                                <a class="dropdown-item" href="<?php echo BASEURL; ?>customers/add.php">
                                    <i class="fa-solid fa-user-plus"></i> Novo tutor
                                </a>
                            </li><?php endif; ?>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-paw"></i> Animais</a>
                        <ul class="dropdown-menu shadow-sm border-0">
                            <li><a class="dropdown-item" href="<?= BASEURL ?>animais/index.php">Gerenciar animais</a></li>
                            <?php if (is_logged_in()): ?><li><a class="dropdown-item" href="<?= BASEURL ?>animais/add.php">Novo animal</a></li><?php endif; ?>
                        </ul>
                    </li>
                    <?php if (is_admin()): ?>
                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-user-lock"></i> Usuários</a><ul class="dropdown-menu shadow-sm border-0"><li><a class="dropdown-item" href="<?= BASEURL ?>usuarios/index.php">Gerenciar usuários</a></li><li><a class="dropdown-item" href="<?= BASEURL ?>usuarios/add.php">Novo usuário</a></li></ul></li>
                    <?php endif; ?>
                    <?php if (is_logged_in()): ?>
                    <li class="nav-item"><span class="nav-link"><?= e(current_user()['nome']) ?> <span class="badge text-bg-light"><?= e(current_user()['nivel']) ?></span></span></li>
                    <li class="nav-item"><form action="<?= BASEURL ?>inc/logout.php" method="post"><?= csrf_field() ?><button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Sair</button></form></li>
                    <?php else: ?><li class="nav-item"><a class="btn btn-primary nav-cta" href="<?= BASEURL ?>inc/login.php"><i class="fa-solid fa-right-to-bracket"></i> Entrar</a></li><?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container app-main">
<?php include ABSPATH."inc/flash.php"; ?>
