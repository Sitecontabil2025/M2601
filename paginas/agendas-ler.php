<?php
$id = (isset($_GET["id"])) ? $_GET["id"] : 0;
$json = json_decode(get_json("https://sitecontabil.com.br/json/?db=sc_agendas&id=$id"));
?>

<?php if(array_key_exists("error", $json)): ?>
    <p><?= $json->error; ?></p>
<?php else: ?>
    <?php foreach($json as $item): ?>
        <h2><?= $item->titulo; ?></h2>
        <div class="bg-light table-responsive">
            <?= html_entity_decode($item->texto) ?>
        </div>
    <?php endforeach; ?>
    <a class="btn btn-primary mt-3" href="<?= link_site('agendas?cat=' . $_GET['cat']) ?>">Voltar para as agendas</a>
<?php endif; ?>