<x-guest-layout>
    <div class="text-center">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Liste des posts publiés de {{ $user->name }}
        </h2>
    </div>

    <div>
        <!-- Posts -->
        @foreach ($messages as $message)
        <div>
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="mb-2">
                    <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $message->user->name }}</span>
                    <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">{{ $message->created_at->format('d/m/Y à H:i') }}</span>
                </div>
                <p class="text-gray-700 dark:text-gray-300">{{ $message->content }}</p>
            </div>
        </div>
        <hr>
        @endforeach
    </div>
</x-guest-layout>