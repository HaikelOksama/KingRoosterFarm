
@role(\App\Enum\UserRole::ADMIN)
<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts.app.sidebar>
@endrole
@role(\App\Enum\UserRole::CUSTOMER)
<x-layouts.app.header :title="$title ?? null">
    <flux:main>
        {{ $slot }}
        
    </flux:main>
</x-layouts.app.header>
@endrole