<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Email</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; font-size: 16px;">
    <h1>Cảm ơn bạn đã mua hàng</h1>
    <h2>Đơn hàng của bạn là: {{ $mailData['order'] -> id }}</h2>

    <h1>Shipping Address</h1>
    <address>
        <strong>{{ $mailData['order'] -> first_name.' '.$mailData['order'] -> last_name }}</strong><br>
        {{ $mailData['order'] -> address }}<br>
        {{ $mailData['order'] -> city }}, {{ $mailData['order']-> zip }} {{ getCountryInfo($mailData['order'] -> country_id) -> name }}<br>
        Phone: {{ $mailData['order'] -> mobile }}<br>
        Email: {{ $mailData['order'] -> email }}
    </address>

    <h2>Sản Phẩm của bạn</h2>
    <table cellpadding = "3" cellpadding="3" border="0" width="700">
        <thead>
            <tr style="background: #CCC">
                <th>Tên Sản Phẩm</th>
                <th>Giá Tiền</th>
                <th>Số Lượng</th>                                        
                <th>Thành Tiền</th>
            </tr>
        </thead>
            <tbody>
                @foreach ($mailData['order'] -> items as $item)
                <tr>
                    <td>{{ $item -> name }}</td>
                    <td>{{ number_format($item -> price,2) }}Đ</td>                                        
                    <td>{{ $item -> qty }}</td>
                    <td>{{ number_format($item -> total) }}Đ</td>
                </tr>
                @endforeach
                                   
                <tr>
                    <th colspan="3" class="right">Giá Sản Phẩm:</th>
                    <td>{{ number_format($mailData['order'] -> subtotal,2) }}Đ</td>
                </tr>
                                    
                <tr>
                    <th colspan="3" class="right">Tiền Vận chuyển:</th>
                    <td>{{ number_format($mailData['order'] -> shipping,2) }}Đ</td>
                </tr>
                <tr>
                    <th colspan="3" class="right">Tổng TIền:</th>
                    <td>{{ number_format($mailData['order'] -> grand_total,2) }}Đ</td>
                </tr>
            </tbody>
    </table>
</body>
</html>