<?php

namespace App\Livewire\Trait;

trait Toast
{
    public function toastSuccess(string $message): void
    {
        $this->dispatch('success', $message);
    }

    public function toastError(string $message): void
    {
        $this->dispatch('error', $message);
    }

    public function toastInfo(string $message): void
    {
        $this->dispatch('info', $message);
    }

    public function toastWarning(string $message): void
    {
        $this->dispatch('warning', $message);
    }
}
