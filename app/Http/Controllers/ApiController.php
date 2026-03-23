<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Operator;

class ApiController extends Controller
{

    public function newOrder()
    {

    }

    public function updateStatus(Request $request)
    {
        $data = $request->all();

        $order = Order::findOrFail($data['id']);
        $order->status = $data['status'];
        $order->wheel_type = $data['wheel_type'];
        $order->pressure_min = $data['pressure_min'];
        $order->pressure_max = $data['pressure_max'];
        $order->pressure_min_real = $data['pressure_min_real'];
        $order->pressure_max_real = $data['pressure_max_real'];
        $order->manufacturer = $data['manufacturer'];
        $order->manufacture_date = $data['manufacture_date'];
        $order->design = $data['design'];
        $order->clase = $data['clase'];
        $order->serial_number = $data['serial_number'];
        $order->wheel_identifier = $data['wheel_identifier'];
        $order->tape_size = $data['tape_size'];
        $order->wheel_distance = $data['wheel_distance'];
        $order->axle_id = $data['axle_id'];
        $order->size = $data['size'];
        $order->grade = $data['grade'];
        $order->tiempo = $data['tiempo'];
        $order->operador = $data['operador'];
        $order->turno = $data['turno'];
        $order->comentario = $data['comentario'];
        $order->re_trabajo = $data['re_trabajo'];
        $order->length_recorded=$data['length_recorded'];
        $order->wip=$data['wip'];
        $order->save();
        return response()->json([
            'success' => true,
            'message' => 'ORDER SUCCESSFULLY'
        ]);
    }

    public function orders()
    {
        return response()->json([
            'orders' => Order::all(),
            'operators' => Operator::all(),
        ]);
    }
}
