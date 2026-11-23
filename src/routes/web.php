<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use SolutionForest\SimpleContactForm\Models\ContactForm;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('contact-forms/{key}', function ($key) {
    $form = ContactForm::findOrFail($key);
    
    return view('contact-form.show', [
        'form' => $form,
        'layout' => [
            'data' => [
                'seo' => new \SolutionForest\FilamentCms\SEO\Support\SEOData(
                    title: 'Contact Form - ' . $form->name,
                    site_name: config('app.name'),
                    locale: app()->getLocale(),
                ),
            ],
        ],
    ]);
})->name('contact-form.display');

Route::get('change-locale/{locale}', function ($locale) {

    App::setLocale($locale);
    Session::put('locale', $locale);

    return redirect()->back();
})->name('locale.switch');

Route::get('/docs/{slug?}', function ($slug = null) {
    $baseUrl = 'https://solutionforest.github.io/plugins-doc-site/docs';
    $url = $baseUrl . ($slug ? '/' . ltrim($slug, '/') : '');
    return redirect()->to($url);
})->name('docs');
