<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Écrire un nouveau post
        </h2>
    </x-slot>

    <form method="post" action="{{ route('posts.store') }}" class="py-12">
        @csrf
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 pt-0 text-gray-900 ">
                   <!-- Contenu du post -->
                   <textarea rows="5" name="content" id="content" placeholder="Contenu du post" maxlength="140" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>

                   <!-- Compteur de caractères -->
                   <div class="mt-3 flex items-center justify-between">
                       <div class="text-sm text-gray-600">
                           <span id="char-count">0</span>/140 caractères
                       </div>
                       <!-- Message de prévention -->
                       <div id="warning-message" class="text-sm font-semibold text-red-600 hidden">
                           Limite dépassée ! Maximum 140 caractères
                       </div>
                   </div>
                </div>

                <div class="p-6 text-gray-900 flex items-center">
                    <!-- Action sur le formulaire -->
                    <div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Poster le message
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        // Compteur de caractères avec message de prévention
        const textarea = document.getElementById('content');
        const charCount = document.getElementById('char-count');
        const warningMessage = document.getElementById('warning-message');
        const maxChars = 140;

        function updateCharCount() {
            const count = textarea.value.length;
            charCount.textContent = count;

            // Afficher/masquer le message de prévention
            if (count > maxChars) {
                warningMessage.classList.remove('hidden');
                textarea.classList.add('border-red-500', 'focus:border-red-500');
            } else {
                warningMessage.classList.add('hidden');
                textarea.classList.remove('border-red-500', 'focus:border-red-500');
            }

            // Changer la couleur du compteur
            if (count > 120) {
                charCount.classList.add('text-red-600', 'font-semibold');
                charCount.classList.remove('text-orange-600');
            } else if (count > 100) {
                charCount.classList.add('text-orange-600');
                charCount.classList.remove('text-red-600', 'font-semibold');
            } else {
                charCount.classList.remove('text-red-600', 'text-orange-600', 'font-semibold');
            }
        }

        textarea.addEventListener('input', updateCharCount);
        
        // Initialiser le compteur au chargement
        updateCharCount();
    </script>
</x-app-layout>