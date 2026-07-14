<?php
require_once 'AccountRepositoryInterface.php';

class AccountRepository  implements AccountRepositoryInterface {
    private array $accounts;
    private array $accountsById = [];

    public function __construct(array $accounts) {
        $this->accounts = $accounts;

        foreach ($accounts as $index => $account) {
            $this->accountsById[$account['id']] = $index;
        }
    }

    public function getAccountById(int $id): ?array {
        $index = $this->accountsById[$id];
        if ($index !== null) {
            return $this->accounts[$index];
        }
        return null;
    }

    public function getAllAccounts(): array
    {
        return $this->accounts;
    }

    public function getAccountBalance(int $id): float
    {
        $account = $this->getAccountById($id);
        return $account ? $account['balance'] : 0.0;
    }

    public function creditAccount(int $id, float $amount): bool
    {
        $index = $this->accountsById[$id];
        if ($index !== null) {
            $this->accounts[$index]['balance'] += $amount;
            return true;
        }
        return false;
    }

    public function debitAccount(int $id, float $amount): bool
    {
        $index = $this->accountsById[$id];
        if ($index !== null) {
            $this->accounts[$index]['balance'] -= $amount;
            return true;
        }
        return false;
    }
}