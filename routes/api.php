<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\Agora\AgoraController;
use App\Http\Controllers\API\VideoCallController;
use App\Http\Controllers\API\AudioCallController;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\API\ContentController;
use App\Http\Controllers\API\MediaController;
use App\Http\Controllers\Api\GeneralSettingController;
use App\Http\Controllers\Api\ReelController;
use App\Http\Controllers\Api\StoryController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
 //===================== General Setting ===========================
Route::get('/settings', [GeneralSettingController::class, 'index']);
Route::get('/settings/{key}', [GeneralSettingController::class, 'show']);
    //===================== General Setting   End===========================
Route::post('/send-otp', [AuthController::class, 'sendOtp']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();


// });


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/agora/token', [AgoraController::class, 'getToken']);

    Route::get('users', action: [AuthController::class, 'onlineuser']);
        Route::post('/update-details', [AuthController::class, 'updateUserDetails']);
     Route::post('upload-media', [MediaController::class,'upload']);
        Route::post('/logout', [AuthController::class, 'logout']);
    //=========================== Video Call Api Start===========================
        Route::post('/video-call/request', [VideoCallController::class, 'requestCall']);
        Route::post('/video-call/{id}/respond', [VideoCallController::class, 'respondCall']);
        Route::post('/video-call/{id}/end', [VideoCallController::class, 'endCall']);
    //========================= Video Call Api End ==============================
    //=========================== Audio Call Api Start===========================
        Route::post('/audio-call/request', [AudioCallController::class,'requestCall']);
        Route::post('/audio-call/{id}/respond', [AudioCallController::class,'respondCall']);
        Route::post('/audio-call/{id}/end', [AudioCallController::class,'endCall']);
    //=========================== Audio Call Api END=============================

    //========================== Chat Api Start =================================
     Route::post('chat/send', [ChatController::class,'sendMessage']);
    Route::get('chat/{receiverId}', [ChatController::class,'fetchMessages']);
    Route::get('chat/seen/{senderId}', [ChatController::class,'markAsSeen']);
    Route::get('chats/recent', [ChatController::class,'recentChats']);
   //========================== Chat Api End =================================
    //========================== Reel Api Start =================================

         Route::post('reels', [ContentController::class,'createReel']);
    Route::get('reels/{id}', [ContentController::class,'viewReel']);
    Route::put('reels/{id}', [ContentController::class,'editReel']);
    Route::delete('reels/{id}', [ContentController::class,'deleteReel']);
    Route::get('reels', [ReelController::class,'index']);
    //========================== Reel Api End =================================

    //==========================Posts ==========================
    Route::post('posts', [ContentController::class,'createPost']);
    Route::get('posts/{id}', [ContentController::class,'viewPost']);
    Route::put('posts/{id}', [ContentController::class,'editPost']);
    Route::delete('posts/{id}', [ContentController::class,'deletePost']);
        //==========================Posts End ==========================


    // ========================== Stories ==========================
        Route::get('/stories', [StoryController::class, 'index']);

    Route::post('stories', [ContentController::class,'createStory']);
    Route::get('stories/{id}', [ContentController::class,'viewStory']);
    Route::put('stories/{id}', [ContentController::class,'editStory']);
    Route::delete('stories/{id}', [ContentController::class,'deleteStory']);
        // ========================== Stories  End==========================



Route::get('', [ContentController::class,'']);
});
