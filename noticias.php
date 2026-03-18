<?php
$titulo_pagina = 'Notícias Empresariais';
$cover = 'assets/images/utilitarios.jpg';
?>
<?php include 'header.php' ?>

<div class="my-5">
    <div class="container">
        <?php $noticias = get_materias('https://sitecontabil.com.br/json/?db=sc_noticias&limite=30') ?>
        <div class="row g-3">
            <?php foreach ($noticias as $k => $n) : ?>
                <div class="col-md-4">
                    <div class="box-noticias h-100">
                        <div class="box-noticias-texts">
                            <div class="box-noticias-data mb-2"><i class="fa-solid fa-sm fa-calendar me-1"></i> <?= date('d/m/Y', strtotime($n->pubdate)) ?></div>
                            <h3 class="h4 fw-lighter mb-4"><?= $n->titulo ?></h3>
                        </div>
                        <div class="box-noticias-button">
                            <a href="<?= link_site('noticias-ler?slug=' . $n->rota) ?>" class="btn btn-dark">Leia na integra</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'scripts.php' ?>
<?php include 'footer.php' ?>