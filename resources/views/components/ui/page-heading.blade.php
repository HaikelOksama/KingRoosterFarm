@props(
    [
        'title' => '',
        'subtitle' => ''
    ]
)

<flux:heading size="xl">{{ $title }}</flux:heading>
<flux:text>{{ $subtitle }}</flux:text>
<flux:separator></flux:separator>
