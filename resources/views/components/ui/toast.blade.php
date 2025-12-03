<div 
    x-data="toastHandler()" 
    x-on:toast.window="add($event.detail)"
    class="fixed top-4 right-4 space-y-2 z-50"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div 
            x-show="toast.show"
            x-transition.duration.300ms
            class="flex items-center px-4 py-3 rounded-lg shadow-lg text-white min-w-[250px]"
            :class="{
                'bg-green-600': toast.type === 'success',
                'bg-blue-600': toast.type === 'info',
                'bg-red-600': toast.type === 'error',
                'bg-yellow-500 text-black': toast.type === 'warning'
            }"
        >
            <span x-text="toast.message"></span>
        </div>
    </template>
</div>