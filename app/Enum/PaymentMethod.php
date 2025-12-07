<?php
namespace App\Enum;

enum PaymentMethod : string {
    case TRANSFER = "transfer";
    case DANA = "dana";
    case COD = "cod";

    public function label() {
        return match($this) {
            PaymentMethod::TRANSFER => "Transfer Bank",
            PaymentMethod::DANA => "E-Wallet Dana",
            PaymentMethod::COD => "Cash On Delivery"
        };
    }
}