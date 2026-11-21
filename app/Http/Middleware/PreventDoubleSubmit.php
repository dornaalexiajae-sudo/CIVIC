<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Makes every change request safe to send twice.
 *
 * The first copy takes a lock named after a fingerprint of the request (who sent it, to which URL,
 * with which data and files). An identical copy that arrives while the first is running waits for it,
 * and one that arrives within a few seconds after it finished gets the same answer. Neither runs
 * the action again. If the cache is down the request simply runs unprotected: this guard must never
 * be the reason a request fails.
 */
class PreventDoubleSubmit
{
    public const BUSY_MESSAGE = 'Your request is already being sent. Please wait a moment.';

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->applies($request)) {
            return $next($request);
        }

        $key = 'double-submit:'.$this->fingerprint($request);

        try {
            $lock = Cache::lock($key.':lock', (int) config('double_submit.lock_seconds'));
            $deadline = microtime(true) + (int) config('double_submit.wait_seconds');

            while (true) {
                if ($lock->get()) {
                    // The first copy may have finished just before we got the lock.
                    if ($replay = $this->replay($request, $key)) {
                        $lock->release();

                        return $replay;
                    }

                    break;
                }

                if ($replay = $this->replay($request, $key)) {
                    return $replay;
                }

                if (microtime(true) >= $deadline) {
                    return $this->busy($request);
                }

                usleep(100_000);
            }
        } catch (Throwable $e) {
            report($e);

            return $next($request);
        }

        try {
            $response = $next($request);
            $this->remember($request, $key, $response);

            return $response;
        } finally {
            try {
                $lock->release();
            } catch (Throwable $e) {
                report($e);
            }
        }
    }

    private function applies(Request $request): bool
    {
        return config('double_submit.enabled')
            && ! in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)
            && ! $request->is(...(array) config('double_submit.except'));
    }

    /** Who sent what to where. Files count by name and size, so a big upload is never read twice. */
    private function fingerprint(Request $request): string
    {
        $user = $request->user()?->getAuthIdentifier();
        $sender = $user !== null
            ? 'user'.$user
            : ($request->hasSession() ? 'session'.$request->session()->getId() : 'ip'.$request->ip());

        $input = Arr::except($request->all(), array_merge(['_token', '_method'], array_keys($request->allFiles())));
        $files = collect(Arr::flatten($request->allFiles()))
            ->map(fn ($file) => $file->getClientOriginalName().':'.$file->getSize())
            ->implode(',');

        return sha1(implode('|', [$request->method(), $request->path(), $sender, json_encode($input), $files]));
    }

    /** Keeps the answer of a finished request for a few seconds. Failed requests are not kept, so a retry runs. */
    private function remember(Request $request, string $key, Response $response): void
    {
        try {
            if ($response->getStatusCode() >= 400) {
                return;
            }

            if ($response instanceof JsonResponse) {
                $answer = ['type' => 'json', 'status' => $response->getStatusCode(), 'body' => $response->getContent()];
            } elseif ($response instanceof RedirectResponse) {
                $flashed = $request->hasSession() ? (array) $request->session()->get('_flash.new', []) : [];
                if (in_array('errors', $flashed, true)) {
                    return; // a failed form: the resident fixes it and sends again
                }

                $flash = [];
                foreach (array_diff($flashed, ['_old_input']) as $name) {
                    $flash[$name] = $request->session()->get($name);
                }
                $answer = ['type' => 'redirect', 'url' => $response->getTargetUrl(), 'flash' => $flash];
            } else {
                return;
            }

            Cache::put($key.':done', $answer, (int) config('double_submit.window_seconds'));
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function replay(Request $request, string $key): ?Response
    {
        $answer = Cache::get($key.':done');

        if (! is_array($answer)) {
            return null;
        }

        if ($answer['type'] === 'json') {
            return new JsonResponse($answer['body'], $answer['status'], [], 0, true);
        }

        // The first copy's message (e.g. "saved") is put back, because this copy's session was read before it was written.
        if ($request->hasSession()) {
            foreach ($answer['flash'] as $name => $value) {
                $request->session()->flash($name, $value);
            }
        }

        return redirect()->to($answer['url']);
    }

    private function busy(Request $request): Response
    {
        return $request->expectsJson()
            ? new JsonResponse(['message' => self::BUSY_MESSAGE, 'duplicate' => true], 409)
            : redirect()->back();
    }
}
