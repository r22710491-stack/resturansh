<?php

namespace App\Http\Controllers;




use App\Models\havapeyma;
use App\Models\orderfoods;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;

class OrderfoodsController extends Controller
{
    public function store(Request $request)
    {
        $orderfoods =   orderfoods::create($request->all());
        return response()->json([
            'massage' => 'سفارش با موفقیت ایجاد شد',
            'data' => $orderfoods
        ]);
    }
    public function show(orderfoods $orderfoods)
    {
        return response()->json([
            'message' => 'اطلاعات سفارش با موفقیت ارسال شد',
            'data' => $orderfoods
        ]);
    }
    #[NoReturn]
    public function update(Request $request, Orderfoods $orderfoods )
    {

        $orderfoods->update(\request()->all());
        $orderfoods  = orderfoods::find($orderfoods->id);

        return response()->json([
            'message' => 'اطلاعات سفارش با موفقیت بروزرسانی شد',
            'data' => $orderfoods
        ]);
    }

    public function destroy(orderfoods $orderfoods)
    {
        $orderfoods->delete();
        return response()->json([
            'massage'=>'حذف سفارش با موفقیت انجام شد',
            'data' => $orderfoods
        ]);
    }




}

