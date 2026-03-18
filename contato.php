<?php
$titulo_pagina = 'Entre em Contato';
$cover = 'assets/images/contato.jpg';
?>
<?php include 'header.php' ?>

<div class="my-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bg-primary p-5 rounded">
                    <h2 class="h5 fw-lighter">Tem alguma dúvida?</h2>
                    <h3 class="display-5 fw-bolder mb-5">Fale conosco agora.</h3>
                    <h2>Localização</h2>
                    <div class="row g-2 mb-3">
                        <div class="col-auto">
                            <i class="fa-solid fa-fw fa-map-marker"></i>
                        </div>
                        <div class="col">
                            <?= $endereco ?> - <?= $bairro ?><br>
                            <?= $cidade ?> - <?= $cep ?>
                        </div>
                    </div>
                    
                    <h2>Contato</h2>
                    <div class="row g-2">
                        <div class="col-auto">
                            <i class="fa-solid fa-fw fa-phone"></i>
                        </div>
                        <div class="col">
                            <a href="<?= phone_link($telefone) ?>" class="text-body"><?= $telefone ?></a>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-auto">
                            <i class="fa-brands fa-fw fa-whatsapp"></i>
                        </div>
                        <div class="col">
                            <a href="<?= whatsapp_link($whatsapp) ?>" class="text-body"><?= $whatsapp ?></a>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-auto">
                            <i class="fa-solid fa-fw fa-envelope"></i>
                        </div>
                        <div class="col">
                            <a href="mailto:<?= $email ?>" class="text-body"><?= $email ?></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg">
                <div class="box-mapa">
                    <?= $mapa_iframe ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'scripts.php' ?>
<?php include 'footer.php' ?>