<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurants;
use App\Models\MenuItems;

class RestaurantController extends Controller
{
    public function callApi()
    {
        // return view('call-api');
        $restaurants = Restaurants::with('menuItems')->get();
        return  $restaurants ;
    }

    public function insertMenuItems()
    {
        $menuItem = new MenuItems();
        $menuItem->restaurant_id = 1; // Assuming the restaurant with ID 1 exists
        $menuItem->name = 'Burger';
        // $menuItem->description = 'A delicious new dish';
        $menuItem->price = 150;
        $menuItem->available = 0;
        $menuItem->save();

        return response()->json(['message' => 'Menu item added successfully', 'menu_item' => $menuItem]);   
    }

    public function filterMenuItems(){
    //    $avilableItems = MenuItems::Where('available', '1')->get();
       //    return response()->json(['message' => 'Available Dishes' , 'available dishes Data' => $avilableItems]);

    //    $tajRestaurantDishes = MenuItems::Where('restaurant_id', '2')->get();
    //    return response()->json(['message' => 'Taj hotel dishes' , 'taj Hotel dishes data' => $tajRestaurantDishes]);


    }

}
