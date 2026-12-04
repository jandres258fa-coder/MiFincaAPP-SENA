<?php
namespace App\Http\Middleware;
use Inertia\Middleware;
class HandleInertiaRequests extends Middleware {
 protected $rootView = 'app';
 public function version($request): ?string { return parent::version($request); }
 public function share($request): array {
  return array_merge(parent::share($request), [
   'auth.user' => fn () => $request->user() ? ['id'=>$request->user()->id,'name'=>$request->user()->name,'email'=>$request->user()->email] : null,
   'flash.success' => fn () => $request->session()->get('success'),
   'errors' => fn () => $request->session()->get('errors') ? $request->session()->get('errors')->getBag('default')->getMessages() : (object)[],
  ]);
 }
}
