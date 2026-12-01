<?php

use App\Http\Controllers\FrontendController\BlogController;
use App\Http\Controllers\FrontendController\ContactController;
use App\Http\Controllers\FrontendController\CustomPageController;
use App\Http\Controllers\FrontendController\DomainPageController;
use App\Http\Controllers\FrontendController\HomeController;
use App\Http\Controllers\FrontendController\HostingPageController;
use App\Http\Controllers\FrontendController\NewsletterController;
use App\Http\Controllers\FrontendController\PageController;
use Illuminate\Support\Facades\Route;

// ******************//
/**
 *    Frontend
 */
// ******************//
// All Index Pages Routing
Route::get('/', [HomeController::class, 'index'])->name('home');

// Demo home pages (Home Two is the default home page above)
Route::controller(HomeController::class)->group(function () {
    Route::get('index-one', 'indexOne')->name('indexOne');
    Route::get('index-two', 'indexTwo')->name('indexTwo');
    Route::get('index-three', 'indexThree')->name('indexThree');
    Route::get('index-four', 'indexFour')->name('indexFour');
    Route::get('index-five', 'indexFive')->name('indexFive');
    Route::get('index-six', 'indexSix')->name('indexSix');
    Route::get('index-seven', 'indexSeven')->name('indexSeven');
    Route::get('index-eight', 'indexEight')->name('indexEight');
    Route::get('index-nine', 'indexNine')->name('indexNine');
    Route::get('index-ten', 'indexTen')->name('indexTen');
    Route::get('index-eleven', 'indexEleven')->name('indexEleven');
});

// Hosting Pages Routing
Route::controller(HostingPageController::class)->group(function () {
    Route::get('shared-hosting', 'sharedHosting')->name('sharedHosting');
    Route::get('wordpress-hosting', 'WordPressHosting')->name('WordPressHosting');
    Route::get('vps-hosting', 'vpsHosting')->name('vpsHosting');
    Route::get('reseller-hosting', 'resellerHosting')->name('resellerHosting');
    Route::get('dedicated-hosting', 'dedicatedHosting')->name('dedicatedHosting');
    Route::get('cloud-hosting', 'cloudHosting')->name('cloudHosting');
});

// Domain Pages Routing
Route::controller(DomainPageController::class)->group(function () {
    Route::get('domain-checker', 'domainChecker')->name('domainChecker');
    Route::get('domain-transfer', 'domainTransfer')->name('domainTransfer');
    Route::get('domain-register', 'domainRegister')->name('domainRegister');
    Route::get('whois', 'whois')->name('whois');
});

// Other Pages Routing
Route::controller(PageController::class)->group(function () {
    Route::get('about', 'about')->name('about');
    Route::get('pricing', 'pricing')->name('pricing');
    Route::get('pricing-package', 'pricingPackage')->name('pricingPackage');
    Route::get('pricing-comparision', 'pricingComparision')->name('pricingComparision');
    Route::get('payment-method', 'paymentMethod')->name('paymentMethod');
    Route::get('affiliate', 'affiliate')->name('affiliate');
    Route::get('business-mail', 'businessMail')->name('businessMail');
    Route::get('ssl-certificate', 'sslCertificate')->name('sslCertificate');
    Route::get('partner', 'partner')->name('partner');
    Route::get('maintenance', 'maintenance')->name('maintenance');
    Route::get('black-friday', 'blackFriday')->name('blackFriday');
    Route::get('game-details', 'gameDetails')->name('gameDetails');
    Route::get('technology', 'technology')->name('technology');
    Route::get('data-center', 'dataCenter')->name('dataCenter');
    Route::get('faq', 'faq')->name('faq');
    Route::get('support', 'support')->name('support');
    Route::get('knowledgebase', 'knowledgebase')->name('knowledgebase');
    Route::get('hosting-offer', 'hostingOffer')->name('hostingOffer');
    Route::get('error', 'errorPage')->name('errorPage');
});

// ******************//
/**
 *    Customer accounts live in WHMCS: these old URLs just forward there.
 */
// ******************//
$toWhmcs = function (string $key, string $default) {
    return function () use ($key, $default) {
        $url = whmcs_url(cms('global.whmcs.'.$key) ?: $default);

        return $url === '#' ? redirect()->route('home') : redirect()->away($url);
    };
};
Route::get('sing-in', $toWhmcs('login_path', 'clientarea.php'))->name('signIn');
Route::get('sing-up', $toWhmcs('register_path', 'register.php'))->name('signUp');
Route::get('forgot-password', $toWhmcs('reset_path', 'pwreset.php'))->name('password.request');
Route::redirect('login', '/admin/login')->name('login');

// ******************//
/**
 *    Blog, contact, custom pages
 */
// ******************//
Route::get('blog', [BlogController::class, 'index'])->name('blog');
Route::get('blog-grid', [BlogController::class, 'grid'])->name('blogGrid');
Route::get('blog-list', [BlogController::class, 'list'])->name('blogList');
Route::get('blog-details', [BlogController::class, 'legacyDetails'])->name('blogDetails');
Route::get('blog/{slug}', [BlogController::class, 'show'])->where('slug', '[A-Za-z0-9\-_]+')->name('blog.show');

Route::view('contact', 'Frontend.Pages.contact', ['bodyClass' => ''])->name('contact');
Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.send');

Route::post('newsletter', [NewsletterController::class, 'store'])->middleware('throttle:6,1')->name('newsletter.subscribe');

// old template typo kept as a permanent redirect
Route::redirect('wprdpress-hosting', '/wordpress-hosting', 301);

// Must stay LAST: serves pages created in Admin → Custom Pages at /{slug}
Route::get('{slug}', [CustomPageController::class, 'show'])->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('custom.page');
