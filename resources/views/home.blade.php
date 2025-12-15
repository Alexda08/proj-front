@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <main class="flex-grow flex items-center justify-center flex-col">
        <div class="text-center">
            <h2 class="text-3xl font-bold mb-4">Bienvenido a la Home</h2>
            <p class="text-gray-600">Esta es la página principal de la aplicación.</p>
        </div>

        {{-- <pre class="bg-gray-100 p-4 rounded text-left overflow-x-auto">
            {{ json_encode($enabledModules, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
        </pre> --}}

        @php
            $showQuestionsAnswers = false;
            if (isset($enabledModules['data'])) {
                foreach ($enabledModules['data'] as $moduleItem) {
                    if (isset($moduleItem['module_id']) && $moduleItem['module_id'] == 1 && $moduleItem['is_active']) {
                        $showQuestionsAnswers = true;
                        break;
                    }
                }
            }
        @endphp

        @if ($showQuestionsAnswers)
            @include('snippets.questions-answers', ['enabledModules' => $enabledModules['data'][0]])
        @endif
    </main>
@endsection