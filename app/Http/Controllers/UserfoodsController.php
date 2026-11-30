<?php

namespace App\Http\Controllers;




use App\Models\havapeyma;
use App\Models\userfoods;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;

class UserfoodsController extends Controller
{
    public function store(Request $request)
    {
        $userfoods =   userfoods::create($request->all());
        return response()->json([
            'massage' => 'مشتری با موفقیت ایجاد شد',
            'data' => $userfoods
        ]);
    }
    public function show(userfoods $userfoods)
    {
        return response()->json([
            'message' => 'اطلاعات مشتری با موفقیت ارسال شد',
            'data' => $userfoods
        ]);
    }
    #[NoReturn]
    public function update(Request $request, Userfoods $userfoods )
    {

        $userfoods->update(\request()->all());
        $userfoods  = havapeyma::find($userfoods->id);

        return response()->json([
            'message' => 'اطلاعات مشتری با موفقیت بروزرسانی شد',
            'data' => $userfoods
        ]);
    }

    public function destroy(havapeyma $userfoods)
    {
        $userfoods->delete();
        return response()->json([
            'massage'=>'حذف مشتری با موفقیت انجام شد',
            'data' => $userfoods
        ]);
    }




}

