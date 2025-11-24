<?php
class BankAccount {
    // Private attributes
    private string $accountNumber;
    private float $balance;
    private array $transactionLog = [];

    // Constructor
    public function __construct(string $accountNumber, float $initialBalance = 0) {
        $this->accountNumber = $accountNumber;
        $this->balance = $initialBalance;
    }

    // Deposit method
    public function deposit(float $amount): bool {
        if ($amount <= 0) {
            echo "Deposit amount must be greater than 0.\n";
            return false;
        }
        $this->balance += $amount;
        $this->transactionLog[] = "Deposited: $amount";
        echo "Successfully deposited $amount. \n Current balance: {$this->balance}\n";
        return true;
    }

    // Withdraw method
    public function withdraw(float $amount): bool {
        if ($amount <= 0) {
            echo "Withdrawal amount must be greater than 0.\n";
            return false;
        }
        if ($amount > $this->balance) {
            echo "Insufficient balance for withdrawal.\n";
            return false;
        }
        $this->balance -= $amount;
        $this->transactionLog[] = "Withdrew: $amount";
        echo "Successfully withdrew $amount. \n Current balance: {$this->balance}\n";
        return true;
    }

    // Getter for balance
    public function getBalance(): float {
        return $this->balance;
    }

    // Getter for transaction log
    public function getTransactionLog(): array {
        return $this->transactionLog;
    }
}

// Example usage
$account = new BankAccount("1234567890", 1000);

$account->deposit(500);       // Deposits 500
$account->withdraw(200);      // Withdraws 200
$account->withdraw(2000);     // Fails due to insufficient balance

echo "Balance: " . $account->getBalance() . "\n";
echo "Transaction Log:\n";
print_r($account->getTransactionLog());
?>
