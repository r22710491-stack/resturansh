<?php

namespace App\Http\Controllers;




use App\Models\food;
use App\Models\havapeyma;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;

class FoodController extends Controller
{
    public function store(Request $request)
    {
        $food =   food::create($request->all());
        return response()->json([
            'massage' => ' غذا با موفقیت در منو غذا ایجاد شد',
            'data' => $food
        ]);
    }
    public function show(food $food)
    {
        return response()->json([
            'message' => 'اطلاعات غذا با موفقیت ارسال شد',
            'data' => $food
        ]);
    }
    #[NoReturn]
    public function update(Request $request, Food $food )
    {

        $food->update(\request()->all());
        $food  = havapeyma::find($food->id);

        return response()->json([
            'message' => 'اطلاعات غذا با موفقیت بروزرسانی شد',
            'data' => $food
        ]);
    }

    public function destroy(havapeyma $havapeyma)
    {
        $havapeyma->delete();
        return response()->json([
            'massage'=>'حذف غذا با موفقیت انجام شد',
            'data' => $havapeyma
        ]);
    }




}

