<?php
$json = json_decode(get_json("https://sitecontabil.com.br/json/?db=sc_mod_documentos"));
$pagina = array();

foreach ($json as $k => $m):
    $pagina[$m->id]['titulo'] = $m->titulo;
    $pagina[$m->id]['texto'] = $m->texto;
endforeach;

$id = (isset($_GET["id"])) ? $_GET["id"] : count($json);
?>



<?php if(array_key_exists("error", $json)): ?>
    <p><?= $json->error; ?></p>
<?php else: ?>
    <div class="row g-2 mb-5">
        <?php foreach ($json as $item): ?>
            <div class="col-auto"><a href="<?= link_site('modelos-de-documentos?id=' . $item->id); ?>" class="btn btn-primary"><?= $item->titulo; ?></a></div>
        <?php endforeach; ?>
    </div>
        <h2><?= $pagina[$id]['titulo']; ?></h2>
        <?= html_entity_decode($pagina[$id]['texto']); ?>
<?php endif; ?>