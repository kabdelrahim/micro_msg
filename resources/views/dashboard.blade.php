<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mur de {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- User Info Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6 mb-6">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-2xl">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            @if($user->id === Auth::id())
                                Votre mur personnel
                            @else
                                {{ $messages->count() }} {{ Str::plural('message', $messages->count()) }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Posts Feed -->
            <div class="space-y-4">
                @forelse ($messages as $message)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition-shadow duration-200 border border-gray-200 dark:border-gray-700">
                    <div class="p-4">
                        <!-- User Info -->
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg">
                                    {{ strtoupper(substr($message->user->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-gray-900 dark:text-white">
                                        {{ $message->user->name }}
                                    </span>
                                    <span class="text-gray-500 dark:text-gray-400">·</span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $message->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <!-- Message Content -->
                                <p class="mt-2 text-gray-800 dark:text-gray-200 text-base break-words whitespace-normal leading-relaxed">
                                    {{ $message->content }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 text-center">
                    <p class="text-gray-500 dark:text-gray-400">
                        @if($user->id === Auth::id())
                            Vous n'avez pas encore publié de message.
                        @else
                            {{ $user->name }} n'a pas encore publié de message.
                        @endif
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
