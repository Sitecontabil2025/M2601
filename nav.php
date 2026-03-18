<?php
$nav = array(
    array(
        'menu' => 'Home',
        'link' => link_site(),
        'target' => '_self',
        'submenu' => null
    ),
    array(
        'menu' => 'Sobre Nós',
        'link' => link_site('sobre-nos'),
        'target' => '_self',
        'submenu' => null
    ),
    array(
        'menu' => 'Serviços',
        'link' => link_site('servicos'),
        'target' => '_self',
        'submenu' => array(
            array(
                'menu' => 'Assessoria Empresarial',
                'link' => link_site('servicos-assessoria-empresarial'),
                'target' => '_self',
                'submenu' => null
            ),
            array(
                'menu' => 'Contabilidade Completa',
                'link' => link_site('servicos-contabilidade'),
                'target' => '_self',
                'submenu' => null
            ),
            array(
                'menu' => 'Obrigações Trabalhistas',
                'link' => link_site('servicos-trabalhista'),
                'target' => '_self',
                'submenu' => null
            ),
            array(
                'menu' => 'Contabilidade para MEI',
                'link' => link_site('servicos-mei'),
                'target' => '_self',
                'submenu' => null
            )
        )
    ),
    array(
        'menu' => 'Links Úteis',
        'link' => link_site('links-uteis'),
        'target' => '_self',
        'submenu' => null
    ),
    array(
        'menu' => 'Contato',
        'link' => link_site('contato'),
        'target' => '_self',
        'submenu' => null
    ),
);
?>

<?php foreach ($nav as $k => $n) : ?>
    <?php if (!empty($n['submenu'])) : ?>
        <li class="nav-item dropdown-center">
            <a href="<?= $n['link'] ?>" target="<?= $n['target'] ?>" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><?= $n['menu'] ?></a>
            <ul class="dropdown-menu">
                <?php foreach ($n['submenu'] as $k => $s) : ?>
                    <li>
                        <a href="<?= $s['link'] ?>" target="<?= $s['target'] ?>" class="dropdown-item">
                            <?= $s['menu'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </li>
    <?php else : ?>
        <li class="nav-item">
            <a href="<?= $n['link'] ?>" target="<?= $n['target'] ?>" class="nav-link"><?= $n['menu'] ?></a>
        </li>
    <?php endif ?>
<?php endforeach; ?>