<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AdminStores;
use App\Http\Controllers\AdminViews;


Route::get('/', function () {
    return view('auth.login');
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
        return view('AdminPanel.dashboard');
    })->name('dashboard');
});



//Admin Panel Routes
Route::controller(AdminViews::class)->group(function () {
    Route::get('/admin/login', 'adminlogin')->name('adminlogin');
    Route::get('/admin/master', 'master')->name('master');
    Route::get('/admin/submaster', 'submaster')->name('submaster');
    Route::get('/admin/registerdeliveryboy', 'registerdeliveryboy')->name('registerdeliveryboy');
    Route::get('/admin/quizzes', 'blogs')->name('blogsadmin');
    Route::get('/admin/addnewblog', 'addnewblog')->name('addnewblog');
    Route::get('/admin/userslist', 'userslist')->name('userslist');
    Route::get('/admin/myorders/{id}', 'myorders')->name('myorders');
    Route::get('/admin/allorders', 'allorders')->name('allorders');
    Route::get('/admin/vieworderinvoice/{orderid}/{userid}', 'adminorderinvoice')->name('adminorderinvoice');
    Route::get('/admin/getordersbystatus/{selectedStatus}', 'getordersbystatus')->name('getordersbystatus');
    Route::get('/admin/userprofile/{id}', 'userprofile')->name('admin.userprofile');
    Route::get('/admin/adminprofile', 'adminprofile')->name('admin.adminprofile');
    Route::get('/admin/editBlog/{id}', 'editBlog')->name('admin.editBlog');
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
    Route::post('/admin/insertform', 'insertform')->name('insertform');
    Route::get('/admin/getattributes/{servicetype}/{servicename}', 'getattributes')->name('getattributes');
    Route::get('/admin/deleteattribute/{id}', 'deleteattribute')->name('deleteattribute');
    Route::post('/admin/updateattributes', 'updateattributes')->name('updateattributes');
    Route::post('/admin/insertpricingform', 'insertpricingform')->name('insertpricingform');
    Route::get('/admin/deleteuser/{id}', 'deleteuser')->name('deleteuser');
    Route::post('/admin/registerboy', 'registerboy')->name('registerboy');
    Route::get('/admin/deletedelivery/{id}', 'deletedelivery')->name('deletedelivery');
    Route::post('/admin/updatedelivery', 'updatedelivery')->name('updatedelivery');
    Route::post('/admin/updateactivationstatus', 'updateactivationstatus')->name('updateactivationstatus');
    Route::post('/admin/updateorderstatus', 'updateorderstatus')->name('updateorderstatus');
    Route::post('/admin/filterordersbydates', 'filterordersbydates')->name('filterordersbydates');
    Route::post('/admin/filterusersbydate', 'filterusersbydate')->name('filterusersbydate');
    Route::post('/admin/filteruserbymobile', 'filteruserbymobile')->name('filteruserbymobile');
    Route::post('/admin/updateCompulsory', 'updateCompulsory')->name('updateCompulsory');
    Route::post('/admin/update-user-roles', 'updateuserroles')->name('updateuserroles');
    Route::post('/admin/newAdduserAdmin', 'newAdduserAdmin')->name('newAdduserAdmin');
    Route::get('/admin/deleteUser/{id}', 'deleteUser')->name('deleteUser');
    Route::post('/change-passoword', 'changepassword')->name('admin.changepassword');
    Route::post('/storeQuizz', 'storeQuizz')->name('admin.storeQuizz');
    Route::post('/updateQuizz', 'updateQuizz')->name('admin.updateQuizz');
    Route::get('/deleteQuizz/{id}', 'deleteQuizz')->name('deleteQuizz');

});
