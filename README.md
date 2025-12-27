# VaultPay

VaultPay is a double-entry digital wallet system that mirrors real banking transaction engines.

## Setup
1. Install XAMPP
2. Start Apache & MySQL
3. Create database `vaultpay`
4. Import database.sql
5. Copy project to htdocs/vaultpay
6. Visit http://localhost/vaultpay

## Core Concept
Each transaction creates two ledger entries:
- Debit
- Credit

This guarantees financial integrity.

## Users
- Auto wallet creation
- Deposit
- Transfer
- Ledger history

## Admin
- View all balances
- Monitor system integrity

## Built For
Isaac Arch – Enterprise FinTech Systems