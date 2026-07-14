<?php
require_once 'AccountRepositoryInterface.php';
require_once 'AccountRepository.php';
require_once 'TransferService.php';
require_once 'Container.php';

$accounts = json_decode(file_get_contents('accounts.json'), JSON_PRETTY_PRINT);
?>
<pre>
    <?php print_r($accounts); ?>
</pre>

<?php

$container = new Container();

$container->bind(AccountRepositoryInterface::class, function () use ($accounts) {
    return new AccountRepository($accounts);
});

$service = $container->make(TransferService::class);

$service->transfer(2, 1, 2000);
