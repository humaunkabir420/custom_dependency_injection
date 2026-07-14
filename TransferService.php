<?php
require_once 'AccountRepositoryInterface.php';

class TransferService {

    private AccountRepositoryInterface $repo;

    public function __construct(AccountRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function transfer(int $fromId, int $toId, int $amount): void
    {
        echo "Starting transfer $fromId $toId $amount\n";

        if ($this->repo->getAccountBalance($fromId) < $amount) {
            echo "Insufficient balance\n";
            return;
        }

        $this->repo->debitAccount($fromId, $amount);
        $this->repo->creditAccount($toId, $amount);

        echo "Transfer $amount succeeded\n";
    }
}
