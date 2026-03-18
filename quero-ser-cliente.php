<?php
$titulo_pagina = 'Quero ser cliente';
$cover = 'assets/images/sobre-nos.jpg';
?>
<?php include 'header.php' ?>

<div class="my-5">
    <div class="container">
        <p> Mais praticidade e tranquilidade! Acompanhe tudo o que acontece na contabilidade de sua empresa de forma segura. Deixe a burocracia por nossa conta e tenha mais tempo para cuidar do seu negócio. </p>

        <div class="bg-primary p-3 p-md-6 rounded my-5">
            <div class="row g-5 text-align-center">
                <div class="col-lg-4">
                    <i class="fa-2x fas fa-piggy-bank p-3 text-primary rounded" style="background-color:var(--bs-body-color)"></i>
                    <h2 class="h4 fw-bolder my-4">Comece Agora</h2>
                    <p class="small m-0">Faça seu cadastro, estamos prontos para contabilizar o seu sucesso.</p>
                </div>
                <div class="col-lg-4">
                    <i class="fa-2x fas fa-hand-holding-heart p-3 text-primary rounded" style="background-color:var(--bs-body-color)"></i>
                    <h2 class="h4 fw-bolder my-4">Apoio Total</h2>
                    <p class="small m-0">Nossa equipe estará sempre pronta para te ajudar, conte conosco.</p>
                </div>
                <div class="col-lg-4">
                    <i class="fa-2x fas fa-handshake p-3 text-primary rounded" style="background-color:var(--bs-body-color)"></i>
                    <h2 class="h4 fw-bolder my-4">Parceria de Sucesso</h2>
                    <p class="small m-0">Cuidamos da sua contabilidade para você cuidar do seu negócio.</p>
                </div>
            </div>
        </div>

        <div class="row my-8">
            <div class="col-md text-center">
                <div class="mb-3 bg-primary text-body d-flex align-items-center justify-content-center mx-auto" style="width:100px; height:100px; border-radius:50%;">
                    <i class="fa-2x fas fa-user-edit"></i>
                </div>
                <h2 class="h4 fw-bolder my-4">Cadastro e Pagamento</h2>
                <p class="small">Você preenche online algumas informações da sua empresa para entender se conseguimos te atender e depois você paga a primeira mensalidade do seu serviço de contabilidade.</p>
            </div>
            <div class="col-md text-center">
                <div class="mb-3 bg-primary text-body d-flex align-items-center justify-content-center mx-auto" style="width:100px; height:100px; border-radius:50%;">
                    <i class="fa-2x fas fa-folder"></i>
                </div>
                <h2 class="h4 fw-bolder my-4">Documentação</h2>
                <p class="small">Nós vamos te ajudar em todo processo de troca de contador, usando o seu e-CNPJ ou conversando com o seu contador para pegar todos os documentos necessários para mudança.</p>
            </div>
            <div class="col-md text-center">
                <div class="mb-3 bg-primary text-body d-flex align-items-center justify-content-center mx-auto" style="width:100px; height:100px; border-radius:50%;">
                    <i class="fa-2x fas fa-check"></i>
                </div>
                <h2 class="h4 fw-bolder my-4">Bem Vindo</h2>
                <p class="small">Depois disso você já é parte do time, onde você economiza tempo e dinheiro com serviço de qualidade.</p>
            </div>
        </div>

        <div class="bg-primary p-4 rounded">
            <div class="row gy-4 gy-lg-0 align-items-center">
                <div class="col">
                    <p class="text-tag m-0"> Troque agora mesmo de contador!</p>
                    <h3 class="m-0 fw-bolder m-0">Não fique com dúvidas, nós resolvemos tudo para você!</h3>
                </div>
                <div class="col-auto">
                    <a href="<?= whatsapp_link('Olá, Quero ser cliente!') ?>" class="btn btn-body">falar com especialista</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'scripts.php' ?>
<?php include 'footer.php' ?>