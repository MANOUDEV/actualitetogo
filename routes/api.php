
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Web\Frontoffice\IncludesController;
use App\Http\Controllers\Api\Web\Library\PuzzleCaptchaController;
use App\Http\Controllers\Api\Web\Authentification\LoginController;
use App\Http\Controllers\Api\Web\Authentification\PasswordResetController;
use App\Http\Controllers\Api\Web\Authentification\RegistrationController;
use App\Http\Controllers\Api\Web\Authentification\SocialAuthController;
use App\Http\Controllers\Api\Web\Authentification\ProfileController;
use App\Http\Controllers\Api\Web\Frontoffice\HomeController;

Route::prefix('frontoffice')->group(function () {
    Route::prefix('header')->controller(IncludesController::class)->group(function () {
        Route::get('/togoactualite', 'togoactualiteRequestData');
        Route::get('/rubriques', 'rubriquesRequestData');
        Route::get('/diplomatie', 'diplomatieRequestData');
        Route::get('/chroniques', 'chroniquesRequestData');
        Route::get('/economie', 'economieRequestData');
        Route::get('/diaspora', 'diasporaRequestData');
        Route::get('/fenetreSurLAfrique', 'fenetreSurLAfriqueRequestData');
        Route::get('/international', 'internationalRequestData');
        Route::get('/monde', 'mondeRequestData');
        Route::get('/afrique', 'afriqueRequestData');
        Route::get('/sports', 'sportsRequestData');
        Route::get('/can', 'canRequestData');
        Route::get('/togo', 'togoRequestData');
    });

    Route::prefix('footer')->controller(IncludesController::class)->group(function () {
        Route::post('/newsletter', 'newsletterStoreRequest')->middleware(['captcha.valid:newsletter', 'throttle:5,1']);
        Route::get('/tags_populars', 'tagsRequestData');
        Route::get('/category_populars', 'categoryRequestData');
        Route::get('/articles_populars', 'publicationsRequestData');
    });
});


Route::prefix('home')->controller(HomeController::class)->group(function () {
    Route::get('/togo-politique', 'togoPolitiqueRequestData');
    Route::get('/economie', 'economieRequestData');
    Route::get('/a-ne-pas-manquer', 'aNePasManquerRequestData');
    Route::get('/international', 'internationalRequestData');
    Route::get('/afrique', 'afriqueRequestData');
    Route::get('/important', 'importantRequestData');
    Route::get('/societe', 'societeRequestData');
    Route::get('/sport', 'sportRequestData');
    Route::get('/culture', 'cultureRequestData');
    Route::get('/necrologie', 'necrologieRequestData');
    Route::get('/opinion', 'opinionRequestData');
    Route::get('/faits-divers', 'faitsDiversRequestData');
    Route::get('/education', 'educationRequestData');
    Route::get('/chronique', 'chroniqueRequestData');
    Route::get('/conseil-des-ministres', 'conseilDesMinistresRequestData');
    Route::get('/media', 'mediaRequestData');
});

Route::prefix('captcha')->controller(PuzzleCaptchaController::class)->group(function () {
    Route::get('/puzzle', 'challenge')->middleware('throttle:20,1');
    Route::post('/puzzle/verify', 'verify')->middleware('throttle:20,1');
});

// Route::prefix('auth')->group(function () {
//     Route::controller(RegistrationController::class)->group(function () {
//         Route::post('/register', 'register')->middleware('throttle:5,1');
//         Route::post('/verify-registration-otp', 'verifyOtp')->middleware('throttle:10,1');
//         Route::post('/resend-registration-otp', 'resendOtp')->middleware('throttle:5,1');
//     });

//     Route::controller(PasswordResetController::class)->group(function () {
//         Route::post('/forgot-password', 'forgotPassword')->middleware('throttle:5,1');
//         Route::post('/verify-password-reset-otp', 'verifyPasswordResetOtp')->middleware('throttle:10,1');
//         Route::post('/reset-password', 'resetPassword')->middleware('throttle:5,1');
//     });

//     Route::controller(LoginController::class)->group(function () {
//         Route::post('/login', 'login')->middleware(['captcha.valid:login', 'throttle:10,1']);
//         Route::post('/verify-otp', 'verifyOtp')->middleware('throttle:10,1');
//         Route::post('/resend-otp', 'resendOtp')->middleware('throttle:5,1');
//         Route::post('/refresh', 'refresh')->middleware('throttle:10,1');

//         Route::middleware(['auth:api', 'jwt.version'])->group(function () {
//             Route::get('/me', 'me');
//             Route::post('/logout', 'logout');
//         });
//     });

//     Route::prefix('social/{provider}')->controller(SocialAuthController::class)->group(function () {
//         Route::get('/redirect', 'redirectToProvider')->middleware('throttle:10,1');
//         Route::get('/callback', 'handleProviderCallback')->middleware('throttle:20,1');
//     });

//     Route::middleware(['auth:api', 'jwt.version'])->prefix('profile')->controller(ProfileController::class)->group(function () {
//         Route::get('/', 'show');
//         Route::put('/', 'update');
//         Route::post('/email/request', 'requestEmailChange')->middleware('throttle:5,1');
//         Route::post('/email/verify', 'verifyEmailChange')->middleware('throttle:10,1');
//         Route::put('/password', 'changePassword')->middleware('throttle:5,1');
//     });
// });
