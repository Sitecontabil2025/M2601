<?php
$titulo_pagina = 'Notícias Empresariais';
$cover = 'assets/images/utilitarios.jpg';

require_once('dados.php');

$url = 'https://sitecontabil.com.br/json/?db=sc_noticias&slug='.$_GET['slug'];
$noticia = get_materias($url);

$titulo_pagina = $noticia[0]->titulo;
$descricao_pagina = $noticia[0]->descricao;
?>
<?php include 'header.php' ?>

<div class="my-5">
    <div class="container">
        <div class="row justify-content-between g-3">
            <div class="col-auto">
                <div class="row g-3">
                    <div class="col-auto"><?= date('d/m/Y', strtotime($noticia[0]->pubdate)); ?></div>
                    <div class="col-auto"><i class="fa-solid fa-fw fa-tag me-1"></i> <?= $noticia[0]->fonte; ?></div>
                </div>
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button type="button" class="btn sem-icone btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-share-nodes fa-fw me-2"></i> Compartilhar
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(link_site('noticias-ler?slug='.$noticia[0]->rota)) ?>" target="_blank"><i class="fa-brands fa-fw fa-facebook-square"></i> Facebook</a>
                        <a class="dropdown-item" href="https://api.whatsapp.com/send?text=<?= urlencode(link_site('noticias-ler?slug='.$noticia[0]->rota)) ?>" target="_blank"><i class="fa-brands fa-fw fa-whatsapp-square"></i> WhatsApp</a>
                        <a class="dropdown-item" href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode(link_site('noticias-ler?slug='.$noticia[0]->rota)) ?>&title=<?= urlencode($noticia[0]->titulo) ?>" target="_blank"><i class="fa-brands fa-fw fa-linkedin"></i> Linkedin</a>
                        <a class="dropdown-item" href="https://twitter.com/intent/tweet?url=<?= urlencode(link_site('noticias-ler?slug='.$noticia[0]->rota)) ?>&text=<?= urlencode($noticia[0]->titulo) ?>" target="_blank"><i class="fa-brands fa-fw fa-x-twitter"></i> Twitter</a>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <?= html_entity_decode($noticia[0]->texto) ?>
    </div>
</div>

<?php include 'scripts.php' ?>
<?php include 'footer.php' ?>