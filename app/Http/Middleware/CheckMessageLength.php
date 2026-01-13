<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMessageLength
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('content')) {
            $content = $request->input('content');
            $contentLength = strlen($content);

            if (empty(trim($content))) {
                return response()->json([
                    'message' => 'Le contenu du message ne peut pas être vide.'
                ], 422);
            }

            if ($contentLength > 140) {
                return response()->json([
                    'message' => 'Le message ne peut pas dépasser 140 caractères.',
                    'current_length' => $contentLength,
                    'max_length' => 140
                ], 422);
            }
        }

        return $next($request);
    }
}
