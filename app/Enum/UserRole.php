<?php
namespace App\Enum;

enum UserRole : string {
    case ADMIN = "admin";
    case CUSTOMER = "customer";

    public function label() : string {
        return match($this) {
            UserRole::ADMIN => "Administrator",
            UserRole::CUSTOMER => "Pelanggan"
        };
    }
}