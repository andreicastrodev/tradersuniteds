<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;
use App\Models\User;
use App\Models\PageContent;
use App\Models\userInformation;
use App\Http\Controllers\publicPageController;
use App\Http\Controllers\privatePageController;
use App\Http\Controllers\EducationLevelController;
use App\Http\Controllers\EducationTopicController;
use App\Http\Controllers\EducationCourseController;
use App\Http\Controllers\EducationModuleController;
use App\Http\Controllers\EducationLessonController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\userStatusController;
use App\Http\Controllers\Documents\DocumentsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Documents\DocumentsContentController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\RatingBoardController;
use App\Http\Controllers\UserIPController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\EducationQuizController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Http;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
*/

Route::get('/', [publicPageController::class, 'homepage']);
Route::get('/dispute-resolution', [publicPageController::class, 'disputeResolution']);
Route::get('/unitygains', [publicPageController::class, 'unityGains']);
Route::get('/communitrade', [publicPageController::class, 'communitrade']);
Route::get('/membership-plans', [publicPageController::class, 'offers']);
Route::redirect('/offers', '/membership-plans', 301);
Route::get('/about', [publicPageController::class, 'about']);
Route::get('/partnership-program', [publicPageController::class, 'partnershipProgram']);
Route::get('/alliance', [publicPageController::class, 'trualliance']);
Route::get('/contact-us', [publicPageController::class, 'contact']);
Route::get('/rating-board', [publicPageController::class, 'rating']);


Route::get('/rating-board/companies', [PublicPageController::class, 'ratingCompanies']);

// ✅ Specific first: `/rating-board/{companyId}/review`
Route::get('/rating-board/companies/review/{companyId}', [PublicPageController::class, 'ratingCompanyReview'])
    ->where('companyId', '.*');

// ✅ Reply history (public) - Must come BEFORE review history and single review route
Route::get('/rating-board/companies/{companyDirectory}/{reviewId}/reply/{replyId}/history', [publicPageController::class, 'getReplyHistoryPublic'])
    ->where('companyDirectory', '.*')
    ->where('reviewId', '.*')
    ->where('replyId', '.*')
    ->name('reply.history.public');

// ✅ Review history (public) - Must come BEFORE single review route
Route::get('/rating-board/companies/{companyDirectory}/{reviewId}/history', [publicPageController::class, 'getReviewHistoryPublic'])
    ->where('companyDirectory', '.*')
    ->where('reviewId', '.*')
    ->name('review.history.public');

// ✅ Single review page: `/rating-board/companies/{company-directory}/{review-id}`
Route::get('/rating-board/companies/{companyDirectory}/{reviewId}', [publicPageController::class, 'ratingViewSingleReview'])
    ->where('companyDirectory', '.*')
    ->where('reviewId', '.*');

// ✅ Generic fallback: `/rating-board/{companyId}`
Route::get('/rating-board/companies/{companyId}', [PublicPageController::class, 'ratingViewCompany'])
    ->where('companyId', '.*');

// ✅ API endpoint for async COR section loading
Route::get('/api/rating-board/companies/{companyId}/cor-section', [PublicPageController::class, 'getCorSection'])
    ->where('companyId', '.*');

// ✅ API endpoint for fetching company reviews
Route::get('/api/rating-board/companies/{companyIdOrUrl}/reviews', [PublicPageController::class, 'fetchCompanyReviews'])
    ->where('companyIdOrUrl', '.*');

Route::post('/api/rating-board/claim-request', [PublicPageController::class, 'submitClaimRequest']);


Route::get('/blog/{slug}', [BlogController::class, 'blogCompanies']);
Route::get('/blog', [BlogController::class, 'blog']);
Route::get('/blog-category/{slug?}', [BlogController::class, 'blogCategoryPage']);
// Route::get('/blog/category/{slug?}', [BlogController::class, 'blogCategoryPage']);


Route::get('/alliance/offers', [publicPageController::class, 'truallianceoffers']);
Route::get('/documents', [publicPageController::class, 'documents']);
Route::get('/cookie-policy', [publicPageController::class, 'cookiePolicy']);
Route::get('/privacy-policy', [publicPageController::class, 'privacyPolicy']);
Route::get('/terms-of-use', [publicPageController::class, 'termsOfUse']);
Route::get('/disclaimer', [publicPageController::class, 'disclaimer']);
Route::get('/why-verify-my-identity', [publicPageController::class, 'WhyVerifyMyIdentity']);
Route::get('/giveaway-mechanics', [publicPageController::class, 'giveawayMechanics']);
Route::get('/email/verify/{token}', [publicPageController::class, 'emailVerify']);
Route::get('/search', [publicPageController::class, 'search']);
Route::post('/search', [SearchController::class, 'search'])->name('search');
// Route::get('/feedback', [publicPageController::class, 'feedback']);
// Route::get('/risk-disclosure', [publicPageController::class, 'riskDisclosure']);
// Route::get('/terms-of-service', [publicPageController::class, 'termsOfServices']);
// Route::get('/help-center', [publicPageController::class, 'helpCenter']);
// Route::get('/partnership-program', [publicPageController::class, 'partnershipProgram']);


/* ----------------------------------------- User Pages ---------------------------------------------------------*/

Route::get('/user/dashboard', [privatePageController::class, 'dashboard'])->middleware(['auth'])->name('dashboard');
Route::get('/user/reviews', [privatePageController::class, 'reviews'])->middleware(['auth'])->name('reviews');
Route::get('/user/reviews/{reviewId}', [privatePageController::class, 'getReview'])->middleware(['auth'])->name('getReview');
Route::get('/user/reviews/{reviewId}/history', [privatePageController::class, 'getReviewHistory'])->middleware(['auth'])->name('getReviewHistory');
Route::post('/user/reviews/update', [privatePageController::class, 'updateReview'])->middleware(['auth'])->name('updateReview');
Route::delete('/user/reviews/delete/{reviewId}', [privatePageController::class, 'deleteReview'])->middleware(['auth'])->name('deleteReview');
Route::post('/user/reviews/{reviewId}/like', [privatePageController::class, 'toggleLike'])->name('toggleLike');
Route::post('/user/reviews/{reviewId}/share', [privatePageController::class, 'shareReview'])->name('shareReview');
Route::get('/user/tradegeek', [privatePageController::class, 'tradegeek'])->middleware(['auth'])->name('tradegeek');
Route::get('/user/tradegeek/lessons/{courseId}', [privatePageController::class, 'tradegeekLessons'])->middleware(['auth'])->name('tradegeekLessons');


Route::get('/user/verification', [PrivatePageController::class, 'verification'])
    ->middleware('auth')
    ->name('user-verification-file');

Route::get('/user/download/{user_id}/{date_time}', [PrivatePageController::class, 'download'])
    ->middleware('auth')
    ->name('user-download-file');

    Route::get('/user/view/{user_id}/{date_time}', [PrivatePageController::class, 'viewFile'])
    ->middleware('auth')
    ->name('user-view-file');


/* ----------------------------------------- Homepage API ---------------------------------------------------------*/


Route::get('/api/content/Homepage-section-3', function () {
    $pageContents = PageContent::where('page_name', "Home_page")
    ->where('page_section', 3)
    ->get();
    return response()->json($pageContents);
});

Route::get('/api/content/Homepage-section-4', function () {
    $pageContents = PageContent::where('page_name', "Home_page")
    ->where('page_section', 4)
    ->get();
    return response()->json($pageContents);
});

Route::get('/api/content/Homepage-section-5', function () {
    $pageContents = PageContent::where('page_name', "Home_page")
    ->where('page_section', 5)
    ->get();
    return response()->json($pageContents);
});

Route::get('/api/content/Homepage-section-6', function () {
    $pageContents = PageContent::where('page_name', "Home_page")
    ->where('page_section', 6)
    ->get();
    return response()->json($pageContents);
});

Route::get('/api/content/Homepage-section-7', function () {
    $pageContents = PageContent::where('page_name', "Home_page")
    ->where('page_section', 7)
    ->get();
    return response()->json($pageContents);
});

Route::get('/api/content/Homepage-section-8', function () {
    $pageContents = PageContent::where('page_name', "Home_page")
    ->where('page_section', 8)
    ->get();
    return response()->json($pageContents);
});


Route::get('/api/v2/education/topic', function () {
    $notionApiKey = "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";
    $databaseId = "1a7a067be6da80768d5efa3f7dfc3447";
    $notionUrl = "https://api.notion.com/v1/databases/{$databaseId}/query";
    $cookies = "__cf_bm=I4DXu7jsj4ekJy_6lbLj1g8AYgL.XChg.nb8laaoDvE-1740660302-1.0.1.1-Q2TDzOPMUFFW6LuC8M7x0wfwWYMaDW44UQc7gULfLd76gtrJZMY09uTpeb7o30wkIWZnpWAi7POncwzWDrRKFg; _cfuvid=gby2ZIHK.FlOn_CdMrM0dKakUwMjGXEm4MdyQYqLQio-1740648215244-0.0.1.1-604800000";

    // Make a POST request to Notion API
    $response = Http::withHeaders([
        "Authorization" => "Bearer $notionApiKey",
        "Content-Type" => "application/json",
        "Notion-Version" => "2022-06-28",
        'Cookie' => $cookies,
    ])->post($notionUrl, [
        'sorts' => [
            [
                'property' => 'Last ordered',
                'direction' => 'ascending',
            ],
        ],
    ]);

    // Return Notion's response as JSON
    return response()->json($response->json());
});


/* ----------------------------------------- Education Pages ---------------------------------------------------------*/

Route::get('/tradegeek', [publicPageController::class, 'tradeGeek']);
Route::get('/tradegeek/{slug}', [publicPageController::class, 'tradeGeekCourses']);
Route::get('/tradegeek/{topic}/{slug}', [publicPageController::class, 'tradeGeekCourse']);
Route::get('/tradegeek/{topic}/{course}/{slug}', [publicPageController::class, 'tradeGeekLesson']);

/* ----------------------------------------- Quiz Routes ---------------------------------------------------------*/

Route::middleware('auth')->group(function () {
    Route::get('/tradegeek/{topic}/{course}/quiz/{module_id}', [EducationQuizController::class, 'show'])->name('quiz.show');
    Route::post('/quiz/start', [EducationQuizController::class, 'start'])->name('quiz.start');
    Route::post('/quiz/submit', [EducationQuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/tradegeek/{topic}/{course}/quiz/{module_id}/results/{attempt_id}', [EducationQuizController::class, 'results'])->name('quiz.results');
});

/* ----------------------------------------- Send a Email API ---------------------------------------------------------*/

Route::post('/submit-form', [FormController::class, 'submitForm']);
Route::post('/submit-notification', [FormController::class, 'submitFormMaintenancePage']);
Route::post('/email-verification', [FormController::class, 'EmailVerification']);
Route::put('/api/verified-email', [FormController::class, 'VerifyEmail'])->name('verify.email');
Route::post('/submit-media-kit-form', [FormController::class, 'submitMediaKitForm']);
Route::post('/communitrade-user-details', [FormController::class, 'circleLogin'])->middleware('cors');
Route::get('/communitrade-user-details', function () {
    return redirect('/');
});

/* ----------------------------------------- Rating Board --------------------------------------------------------- */

Route::post('/submit-company', [RatingBoardController::class, 'addCompany']);
Route::get('/get-all-company', [RatingBoardController::class, 'getCompany']);
Route::get('/get-search-company', [RatingBoardController::class, 'searchCompany']);
Route::get('/get-rank-company', [RatingBoardController::class, 'getCompanyWithRanking']);


# Review
Route::post('/submit-review', [RatingBoardController::class, 'submitReview']);

/* ----------------------------------------- Document API --------------------------------------------------------- */

/* Page Data */
Route::get('/api/page-documents-content/{slug}', [DocumentsController::class, 'page']);
/* Search */

Route::get('/clear-cache', function() {

    $user = Auth::user();

    if ($user->user_flg == 1) {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return response("Caches cleared!")
        ->header('X-Robots-Tag', 'noindex, nofollow');
    } else {
        abort(403, "Unauthorized access.");
    }
   
})


->middleware('auth')
->name('cache-point');




// Route::get('phpinfo', function () {
//     return response(view('pages/phpinfo'))
//         ->header('X-Robots-Tag', 'noindex, nofollow');
// });

Auth::routes(['verify' => true]);

/* ----------------------------------------- Stripe Payment Routes --------------------------------------------------------- */

Route::middleware(['auth'])->group(function () {
    Route::post('/stripe/create-checkout-session', [StripeController::class, 'createCheckoutSession'])->name('stripe.checkout');
    Route::post('/stripe/generate-invoice', [StripeController::class, 'generateInvoice'])->name('stripe.invoice');
    Route::get('/stripe/debug-invoices', [StripeController::class, 'debugInvoices'])->name('stripe.debug');
    Route::post('/stripe/customer-portal', [StripeController::class, 'createCustomerPortalSession'])->name('stripe.customer-portal');
    Route::get('/payment/success', [StripeController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/cancel', [StripeController::class, 'paymentCancel'])->name('payment.cancel');
    
    // Transaction Management Routes
    Route::get('/transactions', [App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [App\Http\Controllers\TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/api/transactions', [App\Http\Controllers\TransactionController::class, 'getTransactions'])->name('api.transactions');
    Route::get('/api/subscription', [App\Http\Controllers\TransactionController::class, 'getCurrentSubscription'])->name('api.subscription');
});

Route::post('/stripe/webhook', [StripeController::class, 'handleWebhook'])->name('stripe.webhook');


require __DIR__.'/auth.php';

require __DIR__.'/user.php';

require __DIR__.'/lesson.php';