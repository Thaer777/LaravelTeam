<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApartmentRequest;
use App\Models\Apartment;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
    public function createNewApartment(StoreApartmentRequest $request)
    {
 $apartmentFields = $request->validated();
$apartmentFields['user_id'] = $request->user()->id;

// فصل العلاقات
$apartmentData = $apartmentFields;
unset($apartmentFields['amenities'], $apartmentFields['phones']);

// إنشاء الشقة
$apartment = Apartment::create($apartmentFields);

// ربط المميزات
if(!empty($apartmentData['amenities'])){
    $apartment->amenities()->sync($apartmentData['amenities']);
}

// إضافة الهواتف
if(!empty($apartmentData['phones'])){
    foreach($apartmentData['phones'] as $phone){
        $apartment->phones()->create(['phone_number' => $phone]);
    }
}

// تحميل العلاقات
$apartment->load('amenities','phones','city.province');

return response()->json([
    'message' => 'Apartment created successfully',
    'price'=> $apartment->price.$apartment->price_unit,
    'title' => $apartment->title,
    'province' => $apartment->city->province->name,
    'city' => $apartment->city->name,
    'amenities' => $apartment->amenities->pluck('name'),
    'phones' => $apartment->phones->pluck('phone_number')
], 201);
}
public function showAllApartments()
{
    $apartments = Apartment::with('amenities','phones','city.province')->get();
    $result = $apartments->map(function($apartment) {
        return [
            'price'=> $apartment->price.$apartment->price_unit,
            'title' => $apartment->title,
            'province' => $apartment->city->province->name,
            'city' => $apartment->city->name,
            'amenities' => $apartment->amenities->pluck('name'),
            'phones' => $apartment->phones->pluck('phone_number')
        ];
    });
    return response()->json($result);
}
}
