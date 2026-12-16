<?php

namespace App\Http\Middleware;

use App\Domain\Localization\SiteLocale;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Symfony\Component\HttpFoundation\Response;

/**
 * Messages for visitors are written in Portuguese where they happen (form requests, domain rules,
 * controllers). For a visitor reading in Spanish or English they are translated once, on the way
 * out, through lang/es.json and lang/en.json, whose keys are the Portuguese sentences.
 * A sentence missing there is shown in Portuguese.
 */
class TranslateUserMessages
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (SiteLocale::current()->isDefault()) {
            return $response;
        }

        if ($request->hasSession()) {
            $this->translateSession($request);
        }
        if ($response instanceof JsonResponse) {
            $response->setData($this->translateJson($response->getData(true)));
        }

        return $response;
    }

    public static function translate(string $message): string
    {
        $translated = __($message);

        return is_string($translated) ? $translated : $message;
    }

    private function translateSession(Request $request): void
    {
        $session = $request->session();
        // Only what this request flashed: re-flashing what it read would show it twice.
        $fresh = (array) $session->get('_flash.new', []);
        $toast = $session->get('toast');
        if (in_array('toast', $fresh, true) && is_string($toast)) {
            $session->flash('toast', self::translate($toast));
        }

        $errors = $session->get('errors');
        if (! in_array('errors', $fresh, true) || ! $errors instanceof ViewErrorBag) {
            return;
        }
        $translated = new ViewErrorBag;
        foreach ($errors->getBags() as $name => $bag) {
            $messages = array_map(fn (array $list) => array_map(fn ($message) => self::translate((string) $message), $list), $bag->getMessages());
            $translated->put($name, new MessageBag($messages));
        }
        $session->flash('errors', $translated);
    }

    private function translateJson(mixed $data): mixed
    {
        if (! is_array($data)) {
            return $data;
        }
        if (isset($data['message']) && is_string($data['message'])) {
            $data['message'] = self::translate($data['message']);
        }
        if (isset($data['errors']) && is_array($data['errors'])) {
            $data['errors'] = array_map(
                fn ($list) => is_array($list) ? array_map(fn ($message) => is_string($message) ? self::translate($message) : $message, $list) : (is_string($list) ? self::translate($list) : $list),
                $data['errors'],
            );
        }

        return $data;
    }
}
