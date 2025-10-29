<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingCharge;
use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Request $request){
        $product = Product::with('product_images') -> find($request -> id);

        if($product == null){
            return response() -> json([
                'status' => false,
                'message' => 'Sản phẩm không tồn tại!! '
            ]);

        }

        if(Cart::count() > 0){
            //echo "Sản phẩm đã được thêm vào giỏ hàng";
            //Sản phẩm trong giỏ hàng
            // Kiểm tra sản phẩm trong giỏ hàng
            // Trả thông báo về 
            //Nếu sản phẩm không có trong giỏ hàng, thêm sản phẩm vào

            $cartContent = Cart::content();
            $productAlreadyExist = false;

            foreach($cartContent as $item){
                if($item -> id == $product -> id){
                    $productAlreadyExist = true;
                }
            }
            if($productAlreadyExist == false){
                Cart::add($product -> id, $product -> title, 1, $product -> price, 
                        ['productImage' => (!empty($product -> product_images)) ? $product -> product_images -> first() : '']);
                
                $status = true;
                $message = $product -> title.' đã được thêm vào giỏ hàng';
                session() -> flash('success', $message);
            }else{
                $status = false;
                $message = '<strong>'.$product -> title.'</strong> đã có sẵn trong giỏ hàng';
            }
        }else{
            //Cart is empty(Giỏ hàng rỗng)
            Cart::add($product -> id, $product -> title, 1, $product -> price, 
                        ['productImage' => (!empty($product -> product_images)) ? $product -> product_images -> first() : '']);

            $status = true;
            $message = $product -> title.'  đã được thêm vào giỏ hàng';
            session() -> flash('success', $message);
        }

        return response() -> json([
            'status' => $status,
            'message' => $message
        ]);
        
        //Cart::add('293ad', 'Product 1', 1, 9.99);
    }

    public function cart(){
        $cartContent = Cart::content();
        //dd($cartContent);
        $data['cartContent'] = $cartContent;
        return view('front.cart', $data);
    }

    public function updateCart(Request $request){
        $rowId = $request -> rowId;
        $qty = $request -> qty;

        //  Kiểm tra qty có trong kho
        $itemInfo = Cart::get($rowId);
        $product = Product::find($itemInfo -> id);
        if($product -> track_qty == 'Yes'){
            if($qty <= $product -> qty){
                Cart::update($rowId, $qty);
                $message = 'Thêm sản phẩm vào giỏ hàng thành công';
                $status = true;
                session() -> flash('success',$message);
            }else{
                $message = 'Số lượng ('.$qty.') vượt quá số lượng trong kho';
                $status = false;
                session() -> flash('error',$message);
            }
        }else{
            Cart::update($rowId, $qty);
            $message = 'Thêm sản phẩm vào giỏ hàng thành công';
            $status = true;
            session() -> flash('success',$message);
        }

        return response() -> json([
            'status' => $status,
            'message' => $message
        
        ]);
        
    }

    public function deleteItem(Request $request){
        $rowId = $request -> rowId;
        //$qty = $request -> qty;

        $itemInfo = Cart::get($rowId);
        if($itemInfo == null){
            $errorMessage = 'Sản phẩm không có trong giỏ hàng';
            session() -> flash('error',$errorMessage);
            return response() -> json([
                'status' => false,
                'message' => $errorMessage
            ]);
        }
        Cart::remove($request -> rowId);

        $message = 'Đã xoá sản phẩm trong giỏ hàng';
        session() -> flash('error',$message);
        return response() -> json([
            'status' => true,
            'message' => $message
        ]);
    }

    public function checkout(){

        //Nếu giỏ hàng trống chuyển hướng đến trang giỏ hàng(redirect() -> route('front.cart'))
        if(Cart::count() == 0){
            return redirect() -> route('front.cart');
        }

        //Nếu người dùng chưa đăng nhập thì chuyển hướng đến trang đăng nhập (redirect() -> route('account.login');)
        if(Auth::check() == false){
            if(!session() -> has('url.intended')){
                session(['url.intended' => url() -> current()]);
            }
            
            return redirect() -> route('account.login');
        }

        $customerAddress = CustomerAddress::where('user_id' ,Auth::user() -> id) -> first();
        session() -> forget('url.intended');

        $countries = Country::orderBy('name','ASC') -> get();

        // Tính chi phí vận chuyển
        if($customerAddress != ''){
            $userCountry = $customerAddress -> country_id;
            $shippingInfo = ShippingCharge::where('country_id', $userCountry) -> first();
            //echo $shippingInfo -> amount;

            $totalQty = 0;
            $totalShippingCharge = 0;
            $grandTotal = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item -> qty;
            }

            //$totalShippingCharge = $totalQty * $shippingInfo;
            $totalShippingCharge = $totalQty * $shippingInfo -> amount;
            $grandTotal = Cart::subtotal(2,'.','') + $totalShippingCharge;
        } else {
            $totalShippingCharge = 0;
            $grandTotal = Cart::subtotal(2,'.','');
        }

        return view('front.checkout', [
            'countries' => $countries,
            'customerAddress' => $customerAddress,
            'totalShippingCharge' => $totalShippingCharge,
            'grandTotal' => $grandTotal
        ]);
    }

    public function processCheckout(Request $request){

        //apply Validator
        $validator = Validator::make($request -> all(),[
            'first_name' => 'required|min:5',
            'last_name' => 'required',
            'email' => 'required|email',
            'country' => 'required',
            'address' => 'required|min:30',
            'city' => 'required',
            'state' => 'required',
            'zip' => 'required',
            'mobile' => 'required'
        ]);

        if($validator -> fails()){
            return response() -> json([
                'message' => 'Vui lòng sửa lỗi',
                'status' => false,
                'errors' => $validator -> errors()
            ]);

        }

        //Lưu thông tin địa chỉ người mua hàng(Customer_address)
        $user = Auth::user();
        //$customerAddress = CustomerAddress::find();
        CustomerAddress::updateOrCreate(
            ['user_id' => $user -> id],
            [
                'user_id' => $user -> id,
                'first_name' => $request -> first_name,
                'last_name' => $request -> last_name,
                'email' => $request -> email,
                'mobile' => $request -> mobile,
                'country_id' => $request -> country,
                'address' => $request -> address,
                'apartment' => $request -> apartment,
                'state' => $request -> state,
                'city' => $request -> city,
                'zip' => $request -> zip,
            ]

        );

         //Lưu dữ liệu đơn hàng(order)

         if($request -> payment_method == 'cod'){
            
            $shipping = 0;
            $discount = 0;
            $subTotal = Cart::subtotal(2,'.','');
            $grandTotal = $subTotal + $shipping;
            //Tính toán chi phí vận chuyển(shipping)
            $shippingInfo = ShippingCharge::where('country_id', $request -> country) -> first();
            $totalQty = 0;

            foreach(Cart::content() as $item){
                $totalQty += $item -> qty;            
            }

            if($shippingInfo != null){
                $shipping = $totalQty * $shippingInfo -> amount;
                $grandTotal = $subTotal + $shipping;

            } else {
                $shippingInfo = ShippingCharge::where('country_id', '') -> first();

                $shipping= $totalQty * $shippingInfo -> amount;
                $grandTotal = $subTotal + $shipping;

            }

            $order = new Order;
            $order -> subtotal = $subTotal;
            $order -> shipping = $shipping;
            $order -> grand_total = $grandTotal; 

            $order -> payment_status = 'not paid';
            $order -> status = 'pending';

            $order -> user_id = $user -> id;
            
            $order -> first_name = $request -> first_name;
            $order -> last_name = $request -> last_name;
            $order -> email = $request -> email;
            $order -> mobile = $request -> mobile;
            $order -> address = $request -> address;
            $order -> apartment = $request -> apartment;
            $order -> state = $request -> state;
            $order -> city = $request -> city;
            $order -> zip = $request -> zip;
            $order -> notes = $request -> order_notes;
            $order -> country_id = $request -> country;
            $order -> save();

            //Lưu thông tin các mặt hàng(order_items)

            foreach(Cart::content() as $item){

                $orderItem = new OrderItem;
                $orderItem -> product_id = $item -> id;
                $orderItem -> order_id = $order -> id;
                $orderItem -> name = $item -> name;
                $orderItem -> qty = $item -> qty;
                $orderItem -> price = $item -> price;
                $orderItem -> total = $item -> price * $item -> qty;
                $orderItem -> save();

            }

            // Gửi email khi đã xác nhận mua hàng
            orderEmail($order -> id);


            session() -> flash('success','Bạn đã đặt hàng thành công.');
            Cart::destroy();

            return response() -> json([
                'message' => 'Lưu hoá đơn thành công.',
                'orderId' => $order -> id,
                'status' => true
            ]);

        } else{

        }
    }

    public function getOrderSummery(Request $request) {
        $subTotal = Cart::subtotal(2,'.','');

        if($request -> country_id > 0){
            $shippingInfo = ShippingCharge::where('country_id', $request -> country_id) -> first();

            $totalQty = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item -> qty;            
            }

            if($shippingInfo != null){
                $shippingCharge = $totalQty * $shippingInfo -> amount;
                $grandTotal = $subTotal + $shippingCharge;

                return response() -> json([
                    'status' => true,
                    'grandTotal' => $grandTotal,
                    'shippingCharge' => $shippingCharge
                ]);
            } else {
                $shippingInfo = ShippingCharge::where('country_id', '') -> first();

                $shippingCharge = $totalQty * $shippingInfo -> amount;
                $grandTotal = $subTotal + $shippingCharge;

                return response() -> json([
                    'status' => true,
                    'grandTotal' => number_format($grandTotal,2),
                    'shippingCharge' => number_format($shippingCharge,2)
                ]);
            }

        }else{
            $totalQty = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item -> qty;            
            }
            $shippingInfo = ShippingCharge::where('country_id', '') -> first();

            $shippingCharge = $totalQty * $shippingInfo -> amount;
            $grandTotal = $subTotal + $shippingCharge;
            return response() -> json([
                'status' => true,
                'grandTotal' => number_format($grandTotal,2),
                'shippingCharge' => number_format(0,2)
            ]);
        }
    }

    public function thankyou($last_name){
        return view('front.thanks', [
            'last_name' =>  $last_name
        ]);
    }
}