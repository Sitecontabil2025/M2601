<!DOCTYPE html>
<?php require_once("dados.php"); ?>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $escritorio; ?> - <?= $titulo_pagina; ?></title>

    <!-- FAVICON -->
    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

    <!-- SEO META TAGS -->
    <meta property="og:title" content="<?= $titulo_pagina; ?>" />
    <meta property="og:description" content="<?= $descricao_pagina; ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?= $escritorio; ?>" />
    <meta property="og:image" content="assets/images/og-img.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="900">
    <meta property="og:image:height" content="600">
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta http-equiv="content-language" content="pt-BR" />
    <meta name="author" content="<?= $escritorio; ?>" />
    <meta name="contact" content="<?= $email; ?>" />
    <meta name="copyright" content="Copyright (c) <?= date("Y"); ?> - <?= $escritorio; ?>." />
    <meta name="description" content="<?= $descricao; ?>" />
    <meta name="keywords" content="<?= $keywords; ?>" />
    <meta name="resource-type" content="website" />

    <!-- ARQUIVOS CSS -->
    <link rel="stylesheet" href="assets/css/style.min.css?v=<?= time() ?>">

    <!-- ARQUIVOS JS -->
    <script src="assets/js/jquery.min.js"> </script>
</head>
<body>
<div class="py-2 bg-primary sticky-lg-top shadow" style="z-index:1021;">
    <div class="container small">
        <div class="row align-items-denter justify-content-between">
            <div class="col-lg-auto d-none d-lg-block">
                <a href="mailto:<?= $email ?>" class="text-body"><i class="fa-solid fa-fw fa-envelope me-2"></i> <?= $email ?></a>
            </div>
            <div class="col-lg-auto">
                <div class="row justify-content-between">
                    <div class="col-auto d-none d-lg-block">
                        <a href="<?= phone_link($telefone) ?>" class="text-body"><i class="fa-solid fa-fw fa-phone me-2"></i> <?= $telefone ?></a>
                    </div>
                    <div class="col-auto">
                        <a href="<?= whatsapp_link($whatsapp) ?>" target="_blank" class="text-body"><i class="fa-brands fa-fw fa-whatsapp me-2"></i> <?= $whatsapp ?></a>
                    </div>
                    <div class="col-auto">
                        <?php if (!empty($facebook) || !empty($instagram) || !empty($linkedin) || !empty($twitter)) : ?>
                            <?php if(!empty($facebook)): ?><a href="<?= $facebook; ?>" target="_blank" class="text-body"><i class="fa-brands fa-fw fa-facebook-f"></i></a><?php endif; ?>
                            <?php if(!empty($instagram)): ?><a href="<?= $instagram; ?>" target="_blank" class="text-body"><i class="fa-brands fa-fw fa-instagram"></i></a><?php endif; ?>
                            <?php if(!empty($linkedin)): ?><a href="<?= $linkedin; ?>" target="_blank" class="text-body"><i class="fa-brands fa-fw fa-linkedin-in"></i></a><?php endif; ?>
                            <?php if(!empty($twitter)): ?><a href="<?= $twitter; ?>" target="_blank" class="text-body"><i class="fa-brands fa-fw fa-x-twitter"></i></a><?php endif; ?>
                        <?php endif ?>
                        <a id="changeTheme" href="#" class="text-body"><i class="fa-solid fa-fw fa-sun"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="cover">
    <img src="<?= $cover ?>" alt="Imagem de cobertura" class="cover-img">
    <div class="cover-filtro"></div>
    
    <div class="py-3 bg-body shadow bg-opacity-50 position-relative">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col col-sm-auto">
                    <a href="<?= link_site() ?>"><img src="assets/images/logo.png" alt="<?= $escritorio ?>" class="header-logo"></a>
                </div>
                <div class="col-auto">
                    <button class="btn sem-icone btn-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
                        <i class="fa-solid fa-bars me-sm-2"></i> <span class="d-none d-sm-inline">Menu</span>
                    </button>
                    <ul class="d-none d-lg-flex header-nav nav">
                        <?php include 'nav.php'; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if (is_home()) : ?>
    <div class="container position-relative py-10">
        <div class="row">
            <div class="col-lg-7">
                <h2 class="display-5 fw-bolder">Cuidamos de toda a contabilidade de sua empresa</h2>
                <p>Conquiste e fidelize seus clientes com estratégias inteligentes, em uma época em que a confiança está em primeiro lugar. Encontre tudo o que precisa em um escritório de Contabilidade!</p>
                <div class="row g-2">
                    <div class="col-auto"><a href="<?= link_site('sobre-nos.php') ?>" class="btn btn-primary">Conheça nossa empresa</a></div>
                    <div class="col-auto"><a href="<?= whatsapp_link('Olá, estou entrando em contato pelo site.') ?>" class="btn btn-outline-primary">Entre em contato</a></div>
                </div>
            </div>
        </div>
    </div>
    <?php else : ?>
        <div class="container position-relative py-5">
            <h2 class="display-5 m-0 fw-bolder"><?= $titulo_pagina ?></h2>
        </div>
    <?php endif ?>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
    <div class="offcanvas-header">
        <a href="<?= link_site() ?>"><img src="assets/images/logo.png" alt="<?= $escritorio ?>" class="header-logo" style="width: 80%;"></a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column">
            <?php include 'nav.php' ?>
        </ul>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const themeToggle = document.getElementById("changeTheme");
    const htmlElement = document.documentElement;
    const themeIcon = themeToggle.querySelector("i"); // Captura o ícone dentro do link
    const savedTheme = localStorage.getItem("theme") || "dark";

    // Função para atualizar o ícone
    function updateIcon(theme) {
        if (theme === "dark") {
            themeIcon.classList.replace("fa-sun", "fa-moon");
        } else {
            themeIcon.classList.replace("fa-moon", "fa-sun");
        }
    }

    // Aplica o tema salvo e atualiza o ícone
    htmlElement.setAttribute("data-bs-theme", savedTheme);
    updateIcon(savedTheme);

    // Alterna entre os temas ao clicar e atualiza o ícone
    themeToggle.addEventListener("click", function (event) {
        event.preventDefault(); // Evita o comportamento padrão do link
        const currentTheme = htmlElement.getAttribute("data-bs-theme");
        const newTheme = currentTheme === "light" ? "dark" : "light";

        htmlElement.setAttribute("data-bs-theme", newTheme);
        localStorage.setItem("theme", newTheme);
        updateIcon(newTheme);
    });
});
</script>