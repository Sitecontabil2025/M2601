<div class="bg-primary py-7">
    <div class="container">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg">
                <div class="col">
                    <h2>Quero ser cliente</h2>
                    <p>Conosco você aproveitará todos os benefícios do melhor escritório de contabilidade.</p>
                    <div class="row g-1">
                        <div class="col-auto"><a href="<?= link_site('abrir-empresa') ?>" class="btn btn-body">Quero abrir minha empresa</a></div>
                        <div class="col-auto"><a href="<?= link_site('quero-ser-cliente') ?>" class="btn btn-body">Quero ser cliente</a></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-auto">
                <h2>Localização</h2>
                <div class="row g-2">
                    <div class="col-auto">
                        <i class="fa-solid fa-fw fa-map-marker"></i>
                    </div>
                    <div class="col">
                        <a href="<?= $mapa_link ?>" target="_blank" class="text-body">
                            <?= $endereco ?> - <?= $bairro ?><br>
                            <?= $cidade ?> - <?= $cep ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-auto">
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
            <div class="col-lg-auto">
                <h2>Siga-nos</h2>
                <div class="row g-2">
                    <div class="col-auto"><a href="<?= $facebook ?>" target="_blank" class="btn-social"><i class="fa-brands fa-facebook-f"></i></a></div>
                    <div class="col-auto"><a href="<?= $instagram ?>" target="_blank" class="btn-social"><i class="fa-brands fa-instagram"></i></a></div>
                    <div class="col-auto"><a href="<?= $linkedin ?>" target="_blank" class="btn-social"><i class="fa-brands fa-linkedin-in"></i></a></div>
                    <div class="col-auto"><a href="<?= $twitter ?>" target="_blank" class="btn-social"><i class="fa-brands fa-x-twitter"></i></a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-primary py-3 border-top">
    <div class="container text-center">
        COPYRIGHT <i class="fa-solid fa-copyright"></i> <?= ano_copy(2026) ?> - <?= $escritorio ?> - Desenvolvido por <a href="https://sitecontabil.com.br/modelos" target="_blank" class="text-body">Sitecontabil</a>®
    </div>
</div>

<a id="whatsapp" class="btn-whatsapp" href="<?= whatsapp_link('Estou entrando em contato pelo site!') ?>" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>
</body>
</html>