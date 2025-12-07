<?php
namespace App\Enum;

enum CheckoutStatus: string {
    case ORDERED = "ordered";
    case PROCESSED = "processed";
    case DELIVERED = "delivered";
    case COMPLETED = "completed";
    case CANCELLED = "cancelled";
    public function label() {
        return match($this) {
            CheckoutStatus::ORDERED => "Di Pesan",
            CheckoutStatus::PROCESSED => "Di Proses",
            CheckoutStatus::DELIVERED => "Di Antar",
            CheckoutStatus::COMPLETED => "Selesai",
            CheckoutStatus::CANCELLED => "Dibatalkan",
        };
    }
}