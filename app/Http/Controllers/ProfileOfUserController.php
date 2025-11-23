<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileToUserRequest;
use App\Models\ProfileOfUser;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\HttpCache\Store;

class ProfileOfUserController extends Controller
{
    public function createProfileOfUser(StoreProfileToUserRequest $request)
    {
        $id_user = Auth::id();
        $validated = $request->validated();
        $validated['user_id'] = $id_user;
        $validated['dateOfBirth'] = Carbon::createFromFormat('d/m/Y', $validated['dateOfBirth'])->format('Y-m-d');
        if($request->hasFile('personalPhoto') )
        {
           $path =  $request->file('personalPhoto')->store('personalPhotos','public');
          $validated['personalPhoto'] = $path;
        }
        if($request->hasFile('IDPhoto') )
        {
           $path =  $request->file('IDPhoto')->store('IDPhotos','public');
          $validated['IDPhoto'] = $path;
        }
        $profile = ProfileOfUser::create($validated);
        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $profile
        ], 201);
    }

}
