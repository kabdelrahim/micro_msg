<x-guest-layout>
    @if (Route::has('login'))
      <div class="fixed top-0 right-0 px-6 py-4 sm:block z-10">
        @auth
          <a href="{{ route('user.wall', Auth::user()) }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white font-semibold">Mon Mur</a>
        @else
          <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white font-semibold">Connexion</a>

          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="ml-4 text-sm bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-full">S'inscrire</a>
          @endif
        @endauth
      </div>
    @endif

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Fil d'actualité</h1>
                <p class="text-gray-600 dark:text-gray-400">Découvrez les derniers messages de la communauté</p>
            </div>

            <!-- Posts Feed -->
            <div class="space-y-4">
                @foreach ($messages as $message)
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
                                    <a href="{{ route('user.wall', $message->user) }}" class="font-bold text-gray-900 dark:text-white hover:underline">
                                        {{ $message->user->name }}
                                    </a>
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
                @endforeach

                @if($messages->isEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 text-center">
                    <p class="text-gray-500 dark:text-gray-400">Aucun message pour le moment. Soyez le premier à poster !</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-guest-layout>