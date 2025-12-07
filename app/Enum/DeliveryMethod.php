<?php
namespace App\Enum;

enum DeliveryMethod : string {
    case PICKUP = "pickup";
    case DELIVERY = "delivery";

    public function label() {
        return match($this) {
            DeliveryMethod::PICKUP => "Ambil Di Tempat",
            DeliveryMethod::DELIVERY => "Diantar"
        };
    }
}