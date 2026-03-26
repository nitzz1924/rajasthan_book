<?php

use App\Http\Controllers\UserStores;
use App\Http\Controllers\UserViews;
use App\Http\Controllers\WebsiteViews;
use App\Models\Quizz;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AdminStores;
use App\Http\Controllers\AdminViews;
use Illuminate\Support\Facades\Http;
use Google\Client;


Route::get('/', function () {
    return view('Website.index');
})
;

Route::post('/logoutuser', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logoutuser');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $allquizzes = Quizz::orderByDesc('created_at')->get();
        $quizzcnt = Quizz::count();
        return view('AdminPanel.blogs', compact('allquizzes', 'quizzcnt'));
    })->name('dashboard');
});



//Admin Panel Routes
Route::controller(AdminViews::class)->group(function () {
    Route::get('/admin/login', 'adminlogin')->name('adminlogin');
    Route::get('/admin/master', 'master')->name('master');
    Route::get('/admin/submaster', 'submaster')->name('submaster');
    Route::get('/admin/quizzes', 'blogs')->name('blogsadmin');
    Route::get('/admin/addnewblog', 'addnewblog')->name('addnewblog');
    Route::get('/admin/userslist', 'userslist')->name('userslist');
    Route::get('/admin/userprofile/{id}', 'userprofile')->name('admin.userprofile');
    Route::get('/admin/adminprofile', 'adminprofile')->name('admin.adminprofile');
    Route::get('/admin/addQuestions/{id}', 'addQuestions')->name('admin.addQuestions');
    Route::get('/admin/addRankings/{id}', 'addRankings')->name('admin.addRankings');
});

Route::controller(AdminStores::class)->group(function () {
    Route::post('/admin/storemaster', 'storemaster')->name('storemaster');
    Route::post('/admin/storesubmaster', 'storesubmaster')->name('storesubmaster');
    Route::get('/admin/getsubmasterajax/{selectedCat}', 'getsubmasterajax')->name('getsubmasterajax');
    Route::post('/admin/updatesubmaster', 'updatesubmaster')->name('updatesubmaster');
    Route::get('/admin/deletemaster/{id}', 'deletemaster')->name('deletemaster');
    Route::post('/admin/updatemaster', 'updatemaster')->name('updatemaster');
    Route::post('/admin/updatesubmaster', 'updatesubmaster')->name('updatesubmaster');
    Route::get('/admin/filterservice/{selectedtype}', 'filterservice')->name('filterservice');
    Route::get('/admin/deleteuser/{id}', 'deleteuser')->name('deleteuser');
    Route::get('/admin/deleteUser/{id}', 'deleteUser')->name('deleteUser');
    Route::post('/change-passoword', 'changepassword')->name('admin.changepassword');
    Route::post('/storeQuizz', 'storeQuizz')->name('admin.storeQuizz');
    Route::post('/updateQuizz', 'updateQuizz')->name('admin.updateQuizz');
    Route::get('/deleteQuizz/{id}', 'deleteQuizz')->name('deleteQuizz');
    Route::post('/InsertQuestion', 'InsertQuestion')->name('admin.InsertQuestion');
    Route::post('/addRank', 'addRank')->name('admin.addRank');
    Route::post('/updateRank', 'updateRank')->name('admin.updateRank');
    Route::get('/deleteRank/{id}', 'deleteRank')->name('deleteRank');
});


#||-----------------------------------------------------------------------------------------------------------------------||


//User Panel View Routes
Route::prefix('user')->controller(UserViews::class)->group(function () {
    Route::get('/Userlogin', 'login')->name('user.login');
    Route::get('/registration', 'registration')->name('user.registration');
    Route::get('/dashboard', 'dashboard')->name('user.dashboard');
    Route::get('/playQuizz/{id}', 'playQuizz')->name('user.playQuizz');
    Route::get('logoutuserpanel', 'logoutuserpanel')->name('user.logoutuserpanel');
    Route::get('myrankings/{id}', 'myrankings')->name('user.myrankings');

});


//User Panel Store Routes
Route::prefix('user')->controller(UserStores::class)->group(function () {
    Route::post('/RegisterUser', 'RegisterUser')->name('user.RegisterUser');
    Route::post('/LoginUser', 'LoginUser')->name('user.LoginUser');
    Route::post('/saveAnswer', 'saveAnswer')->name('user.saveAnswer');
    Route::post('/updateCompletionStatus', 'updateCompletionStatus')->name('user.updateCompletionStatus');

});


#||-----------------------------------------------------------------------------------------------------------------------||

//Website Routes
Route::controller(WebsiteViews::class)->group(function () {
    Route::get('/', 'home')->name('web.home');
    Route::get('/about-us', 'about')->name('web.about');
    Route::get('/our-blogs', 'blogs')->name('web.blogs');
    Route::get('/contact-us', 'contact')->name('web.contact');
});


Route::get('/test-notification', function () {

    $client = new Client();
    $client->setAuthConfig(storage_path('app/firebase.json'));
    $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

    $token = $client->fetchAccessTokenWithAssertion();
    $accessToken = $token['access_token'];

    $fcmToken = "cjXoYNvB4WQVyGhSLxwsNo:APA91bEt-4zKts_SMMAMXdIGpWNz6zbeuLWRmxfHKIDmozyOX3xkB_kGY5HSlUmK9hvY96-EnRjhlMhTjb-cxuYJ9FhbAjIXgZNeM-oEAkCjOM2OD_F2qqE";

    $response = Http::withToken($accessToken)
        ->post("https://fcm.googleapis.com/v1/projects/first-firebase-f0773/messages:send", [
            "message" => [
                "token" => $fcmToken,
                "notification" => [
                    "title" => "🔥 New Notification",
                    "body" => "Now it works with HTTP v1 🚀"
                ],
            ]
        ]);

    return $response->json();
});