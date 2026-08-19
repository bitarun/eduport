<table width="100%" cellpadding="0" cellspacing="0" dir="rtl" style="background-color:#f2f2f2; padding:30px 0;">
    <tr>
        <td align="center">

            <!-- Container -->
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;
                          box-shadow:0 4px 12px rgba(0,0,0,0.1);
                          border-radius:6px;">

                <!-- Title -->
                <tr>
                    <td style="font-family: Tahoma, Arial, sans-serif;
                               text-align:center;
                               font-size:20px;
                               font-weight:bold;
                               padding:20px 20px 10px;">
                        رسید پرداخت
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="font-family: Tahoma, Arial, sans-serif;
                               text-align:right;
                               line-height:2;
                               font-size:15px;
                               padding:0 20px 20px;">
                        {{ $order->user->name }} سلام🌱 <br><br>

                        پرداخت شما با موفقیت انجام شد.<br><br>
                        <strong> مبلغ: {{number_format($order->total_amount /10)}} تومان </strong><br>
                        <strong> کد پیگیری: </strong>{{$order->ref_number}}<br>
                        <strong> شماره تراکنش: </strong> {{$order->transaction_id}}<br><br>

                        <!-- Button -->
                        <table cellpadding="0" cellspacing="0" align="center">
                            <tr>
                                <td style="background-color:#2d3748;
                                           border-radius:4px;">
                                    <a href="{{route('order.invoice',$order->tracking_code)}}"
                                       style="display:inline-block;
                                              padding:7px 14px;
                                              font-family: Tahoma, Arial, sans-serif;
                                              font-size:13px;
                                              color:#ffffff;
                                              text-decoration:none;">
                                        مشاهده فاکتور
                                    </a>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding:20px;">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="border-top:1px solid #e5e5e5;
                                           padding-top:15px;
                                           font-family: Tahoma, Arial, sans-serif;
                                           font-size:12px;
                                           color:#777777;
                                           text-align:center;
                                           line-height:1.8;">
                                    All rights reserved © 2025<br>
                                    <strong><a href="{{config('app.url')}}">{{config('app.name')}}</a></strong> – مرجع
                                    تخصصی آموزش
                                    برنامه‌نویسی
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

            </table>
            <!-- /Container -->

        </td>
    </tr>
</table>
