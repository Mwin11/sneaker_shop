<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\ShippingCharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    public function create(){
        $countries = Country::get();
        $data['countries'] = $countries;

        $shippingCharges = ShippingCharge::select('shipping_charges.*','countries.name')
                            -> leftJoin('countries', 'countries.id','shipping_charges.country_id') -> get();
        $data['shippingCharges'] = $shippingCharges;
        return view('admin.shipping.create', $data);
    }

    public function store(Request $request){
        $validator = Validator::make($request -> all(),[
            'country' => 'required',
            'amount' => 'required|numeric'
        ]);

        if($validator -> passes()){
            $count = ShippingCharge::where('country_id', $request -> country) -> count();

            if($count > 0){
                session() -> flash('error','Thông tin vận chuyển đã có trước');
                return response() -> json([
                    'status' => false,
                    //'errors' => $validator -> errors()
                ]);

            }

            $shipping = new ShippingCharge;
            $shipping -> country_id = $request -> country;
            $shipping -> amount = $request -> amount;
            $shipping -> save();

            session() -> flash('success','Tạo thông tin  vận chuyển thành công');

            return response() -> json([
                'status' => false,
                'errors' => $validator -> errors()
            ]);
        }else{
            return response() -> json([
                'status' => false,
                'errors' => $validator -> errors()
            ]);
        }
    }

    public function edit($id) {
        $countries = Country::get();
        $shippingCharge = ShippingCharge::find($id);
        $data['countries'] = $countries;
        $data['shippingCharge'] = $shippingCharge;
        return view('admin.shipping.edit',$data);
    }

    public function update($id, Request $request){
        $shipping = ShippingCharge::find($id);
        $validator = Validator::make($request -> all(),[
            'country' => 'required',
            'amount' => 'required|numeric'
        ]);

        if($validator -> passes()){

            if($shipping == null){
                session() -> flash('success','Thông tin giao hàng không tồn tại.');
                return response() -> json([
                    'status' => true,
                ]);
            }

            $shipping -> country_id = $request -> country;
            $shipping -> amount = $request -> amount;
            $shipping -> save();

            session() -> flash('success','Cập nhật thông tin  vận chuyển thành công');

            return response() -> json([
                'status' => false,
                'errors' => $validator -> errors()
            ]);
        }else{
            return response() -> json([
                'status' => false,
                'errors' => $validator -> errors()
            ]);
        }
    }

    public function destroy($id) {
        $shippingCharge = ShippingCharge::find($id);

        if($shippingCharge == null){
            session() -> flash('success','Thông tin giao hàng không tồn tại.');
            return response() -> json([
                'status' => true,
            ]);
        }

        $shippingCharge -> delete();
        session() -> flash('success','Đã xoá Thông tin giao hàng.');
        return response() -> json([
            'status' => true,
        ]);

    }
}
