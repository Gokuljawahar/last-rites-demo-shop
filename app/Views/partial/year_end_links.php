<?php
// Downloads the accountant asks for once the year is closed.
$downloads = ['customers' => 'Customer balances'];
$what      = 'ledger';
$mode      = 'export';
?>
<ul class="list-inline" id="year_end_links">
<?php foreach ($downloads as $area => $title): ?>
    <li><a href="<?= site_url($area . '/' . $what . ucfirst($mode)) ?>"><?= esc($title) ?></a></li>
<?php endforeach ?>
</ul>
