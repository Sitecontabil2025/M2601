<?php
$titulo_pagina = 'Abrir minha empresa';
$cover = 'assets/images/sobre-nos.jpg';
?>
<?php include 'header.php' ?>

<div class="my-5">
    <div class="container">
        <p> Ter o próprio negócio é o sonho de muitos brasileiros, mas só em pensar nas etapas para abrir uma empresa, alguns já começam a ter pesadelos. Com o objetivo de ajudar futuros empreendedores que ainda não sabem por onde começar e incentivar aqueles que estão com receio, criamos o guia “Como abrir uma empresa? Passo a passo para tirar as ideias do papel”. </p>

        <div class="bg-primary p-3 p-md-6 rounded my-5">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-auto text-align-center">
                            <div class="p-3 rounded" style="background-color: var(--bs-body-color)">
                                <i class="fas fa-fw fa-2x fa-address-card text-primary"></i>
                            </div>
                        </div>
                        <div class="col text-align-center text-align-md-justify">
                            <h2 class="h4 fw-bolder m-0">1 - Iniciando o cadastro</h2>
                            <p class="small m-0">Precisaremos do seu RG digitalizado (ou foto do documento), o código cartográfico (carnê do IPTU) do endereço em que a empresa será registrada.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-auto text-align-center">
                            <div class="p-3 rounded" style="background-color: var(--bs-body-color)">
                                <i class="fas fa-fw fa-2x fa-comments text-primary"></i>
                            </div>
                        </div>
                        <div class="col text-align-center text-align-md-justify">
                            <h2 class="h4 fw-bolder m-0">2 - Conte-nos o que vai fazer</h2>
                            <p class="small m-0">Qual serviço sua empresa exercerá? Nós identificaremos os CNAEs, o tipo de empresa, o regime de tributação mais econômico e adequado, tudo de acordo com a legislação.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-auto text-align-center">
                            <div class="p-3 rounded" style="background-color: var(--bs-body-color)">
                                <i class="fas fa-fw fa-2x fa-thumbs-up text-primary"></i>
                            </div>
                        </div>
                        <div class="col text-align-center text-align-md-justify">
                            <h2 class="h4 fw-bolder m-0">3 - Abertura de forma digital</h2>
                            <p class="small m-0">Após providenciar o certificado digital e-CPF, iremos prosseguir com o registro da sua empresa. Estaremos disponíveis para te apoiar e ajudar no que for preciso.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-auto text-align-center">
                            <div class="p-3 rounded" style="background-color: var(--bs-body-color)">
                                <i class="fas fa-fw fa-2x fa-bell text-primary"></i>
                            </div>
                        </div>
                        <div class="col text-align-center text-align-md-justify">
                            <h2 class="h4 fw-bolder m-0">4 - Agora está quase tudo pronto</h2>
                            <p class="small m-0">Após protocolar a documentação nos órgãos responsáveis, é só aguardar e em breve sua empresa estará pronta para que nós cuidemos dela com a seriedade e qualidade que merece.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-primary p-4 rounded">
            <div class="row gy-4 gy-lg-0 align-items-center">
                <div class="col">
                    <p class="text-tag mb-0"> Abra sua empresa agora!</p>
                    <h3 class="m-0 fw-bolder mt-0">Não fique com dúvidas, nós resolvemos tudo para você!</h3>
                </div>
                <div class="col-auto">
                    <a href="<?= whatsapp_link('Olá, Quero abrir minha empresa!') ?>" class="btn btn-body">falar com especialista</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'scripts.php' ?>
<?php include 'footer.php' ?>