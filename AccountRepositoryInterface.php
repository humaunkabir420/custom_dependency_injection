<?php

interface AccountRepositoryInterface
{
    public function getAccountById(int $id): ?array;
    public function getAllAccounts(): array;
    public function getAccountBalance(int $id): float;
    public function creditAccount(int $id, float $amount): bool;
    public function debitAccount(int $id, float $amount): bool;
}
