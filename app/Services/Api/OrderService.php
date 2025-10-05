<?php

namespace App\Services\Api ;

use App\Http\Controllers\Controller;
use App\Models\CancelOrder;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Day;
use App\Models\Order;
use App\Models\Room;
use App\Models\RoomOrder;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;

class OrderService extends Controller
{
    public function createOrder($request)
    {
        $days = $request->days;
        list($firstDay, $lastDay) = explode(' - ', $days);

        $start = new DateTime($firstDay);
        $end = new DateTime($lastDay);
        $interval = new DateInterval('P1D'); // 1 kunlik interval
        $period = new DatePeriod($start, $interval, $end);

        $days = [];

        foreach ($period as $date) {
            $days[] = $date->format('Y-m-d');
        }

        // Oxirgi sanani ham qo'shish
        $days[] = $end->format('Y-m-d');

        $categoryID = Product::find($request->product_id)->category_id;
        $product = Product::where('id', $request->product_id)->first();
        $countDays = count($days);

        if ($categoryID != 3) {

            foreach ($days as $day) {
                $date = Day::where('date', $day)->where('product_id', $product->id)->first();
                if (isset($date))
                {
                    return response()->json(['message' => 'Busy']);
                }

            }

            $order = Order::create([
                'product_id' => $request->product_id,
                'user_id' => auth()->user()->id,
            ]);

            $allPrice = 0;

            foreach ($days as $day) {
                $date = Carbon::parse($day);
                if ($date->isSaturday() || $date->isSunday()) {
                    $allPrice += $product->c_weekend_price;
                } else {
                    $allPrice += $product->c_price;
                }

                Day::create([
                    'order_id' => $order->id,
                    'product_id' => $request->product_id,
                    'date' => $day,
                ]);
            }

            $data = Order::find($order->id)->update(['full_price' => $allPrice]);
        }
        else
        {
            //Kelayotgan ma'lumotni array ga o'tkazib olish
            $encodeData = json_encode($request->rooms) ;
            $rooms = json_decode($encodeData, true);

            // tanlangan kunlarda band yoki band emasligini tekshirish
            foreach ($days as $day) {
                $date = Day::where('date', $day)->where('product_id', $product->id)->first();

                foreach($rooms as $room) {
                    $oneRoom = Room::where('id', $room['id'])->first();
                    $oneRoomOrder = RoomOrder::where('room_id', $oneRoom->id)->first();
                    if (isset($date) and $oneRoom->rooms_count < ($oneRoomOrder->orderCountRooms + $room['count']))
                    {
                        return response()->json(['message' => 'Busy']);
                    }
                }

            }

            $order = Order::create([
                'product_id' => $request->product_id,
                'user_id' => auth()->user()->id,
            ]);

            foreach ($days as $day) {
                $date = Carbon::parse($day);

                Day::create([
                    'order_id' => $order->id,
                    'product_id' => $request->product_id,
                    'date' => $day,
                ]);
            }

            $roomsOrder = Room::where('product_id', $request->product_id)->get();
            $allPrice = 0;

            foreach($rooms as $room) {
                $oneRoom = Room::where('id', $room['id'])->first();

                $dayPrice = $oneRoom['how_many_people'] * $oneRoom['one_person_price'] * $room['count'] * $countDays ;

                RoomOrder::create([
                    'order_id' => $order->id,
                    'room_id' => $room['id'],
                    'orderCountRooms' => $room['count'] ,
                    'dailyPrice' => $dayPrice ,
                ]) ;

                $allPrice += $dayPrice;

            }

            $data = Order::find($order->id)->update(['full_price' => $allPrice]);

        }

        $client = auth()->user();

        $invoice = Invoice::create([
            'user_id' => $client->id,
            'order_id' => $order->id,
            'product_id' => $request->product_id,
            'trans_id' => null,
            'total_amount' => $allPrice,
            'organization_fee' => $allPrice * 0.8,
            'service_charge' => $allPrice * 0.2,
            'sms' => null,
            'phone' => $client->phone,
        ]);


        $data = [
            'invoice_id'=>$invoice->id
        ];

        return $this->checkData($data);
    }

    public function cancelOrder($request){

        $user_id = auth()->user()->id ;

        $order = Order::where('id', $request->order_id)->where('user_id', $user_id)->first();

        if (!$order)
            return response()->json(['message' => 'not found']);

        $data = CancelOrder::create([
            'order_id' => $request->order_id,
            'user_id' => $user_id,
            'product_id' => $order->product->id,
            'status' => 'waiting',
        ]);

        return $this->checkData($data) ;
    }
}

?>
