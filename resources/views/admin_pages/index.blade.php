@extends('layouts.admin_layout')
@section('layout')
<main id="main" class="main">
<style>
  .confegration-cell {
    background-color: rgb(0, 227, 150);
    color: white;
}

.immediately-cell {
    background-color: rgb(0, 143, 251);
    color: white;
}

.inquiry-cell {
    background-color: rgb(255, 69, 96);
    color: white;
}

.v-room-cell {
    background-color: rgb(254, 176, 25);
    color: white;
}

.after-sales-cell {
    background-color: rgb(119, 93, 208);
    color: white;
}
</style>
  <div class="pagetitle">
    <h1>@lang('public.Dashboard')</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">@lang('public.Home')</a></li>
        <li class="breadcrumb-item active">@lang('public.Dashboard')</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-8">
        <div class="row">

          <!-- Sales Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card sales-card">
              <div class="card-body">
                <h5 class="card-title">@lang('public.Orders') <span>| @lang('public.Today')</span></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-cart"></i>
                  </div>
                  <div class="ps-3">
                    <h6>
                      {{$totalOrdersCount}}
                    </h6>
                   

                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- End Sales Card -->

          <!-- Revenue Card -->
          <!-- <div class="col-xxl-4 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Revenue <span>| This Month</span></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-currency-dollar"></i>
                  </div>
                  <div class="ps-3">
                    <h6>$3,264</h6>
                    <span class="text-success small pt-1 fw-bold">8%</span> <span class="text-muted small pt-2 ps-1">increase</span>

                  </div>
                </div>
              </div>

            </div> -->
          <!-- </div> -->
          <!-- End Revenue Card -->

          <!-- Customers Card -->
          <div class="col-xxl-4 col-xl-12">

            <div class="card info-card customers-card">
              <div class="card-body">
                <h5 class="card-title">@lang('public.Customers') <span>| @lang('public.This_Year')</span></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{$totalOrdersCount_per_year}}</h6>
                   

                  </div>
                </div>

              </div>
            </div>

          </div><!-- End Customers Card -->
          <div class="col-lg-12">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">@lang('public.Order_Report') | @lang('public.Orders')</h5>

      <!-- Pie Chart -->
      <div id="pieChart"></div>

      <script>
        document.addEventListener("DOMContentLoaded", () => {
          new ApexCharts(document.querySelector("#pieChart"), {
            series: [
              {{ $immediatelyOrdersData->count() }},
              {{ $confegPdfsData->count() }},
              {{ $vRoomOrderData->count() }},
              {{ $inquiryData->count() }},
              {{ $ServiceData->count() }},
              {{ $confegrations_ordersData->count() }}
            ],
            chart: {
              height: 350,
              type: 'pie',
              toolbar: {
                show: true
              }
            },
            labels: ['<i class="bi bi-lightning-fill"></i> Immediately Orders', ' <i class="bi bi-filetype-pdf"></i> Uploaded Confegration', '<i class="bi bi-gem"></i> V-Room Orders', '<i class="bi bi-question-circle"></i> Inquiry Requests', ' <i class="bi bi-wrench"></i> After Sales Services','<i class="bx bx-export"></i> Confegration Orders']
          }).render();
        });
      </script>
      <!-- End Pie Chart -->

    </div>
  </div>
</div>
          <div class="col-12" id="order">
            <div class="card recent-sales overflow-auto">
              <div class="card-body">
                <h5 class="card-title">@lang('public.Recent_Order ')<span>| @lang('public.Today')</span></h5>

                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">@lang('public.Customer')</th>
                      <th scope="col">@lang('public.Category')</th>
                      <th scope="col">@lang('public.Date')</th>
                      <th scope="col">@lang('public.View')</th>
                    </tr>
                  </thead>
                  <tbody>
                    @php
                    $sortedDataing = collect([$unseen_immed_order, $unseen_confeg_order, $unseen_v_room_order, $unseen_service_order,$unseen_inquiry_order,$unseen_confegration_orders_order])
                    ->flatten()
                    ->sortByDesc('created_at');
                    @endphp
                    @foreach ($sortedDataing as $item)
                    @php
                    $encrypted_id = Crypt::encryptString($item->id);
                    
                    @endphp
                    <tr>
                      <td scope="row">{{ $loop->iteration }}</td>
                      <td>{{$item->user->name}}</td>
                      @if ($item instanceof App\Models\Confeg_pdf)
                          <td style="background-color: rgb(0, 227, 150); color: white;" class="confegration-cell"><a href="{{url('admin/Confegration/Order')}}">@lang('public.Uploaded_Confegration')</a></td>
                          <td><a href="{{url('admin/Confegration/Order')}}">{{ $item->created_at->format('F d, Y') }}</a></td>
                          <td><a href="{{url('admin/Confegration/Order')}}"><i class="bi bi-eye-fill"></i></a></td>
                      @elseif ($item instanceof App\Models\Immediately_orders)
                          <td style="background-color: rgb(0, 143, 251); color: white;"><a href="{{url('admin/Immedatly/Order')}}">@lang('public.Immedatly_Order')</a></td>
                          <td><a href="admin/Immediately/Order/Details/{{$encrypted_id}}">{{ $item->created_at->format('F d, Y') }}</a></td>
                          <td><a href="/admin/Immediately/Order/Details/{{$encrypted_id}}"><i class="bi bi-eye-fill"></i></a></td>
                      @elseif ($item instanceof App\Models\Inquiry_data)
                          <td style="background-color: rgb(255, 69, 96); color: white;"><a href="{{url('admin/Inquiry/Request')}}">@lang('public.Inquiry_Request')</a></td>
                          <td><a href="/admin/Inquiry/Order/Details/{{$encrypted_id}}">{{ $item->created_at->format('F d, Y') }}</a></td>
                          <td><a href="/admin/Inquiry/Order/Details/{{$encrypted_id}}"><i class="bi bi-eye-fill"></i></a></td>
                      @elseif ($item instanceof App\Models\v_room_order)
                          <td style="background-color: rgb(254, 176, 25); color: white;"><a href="{{url('admin/V-Room/Order')}}">@lang('public.V-Room_Order')</a></td>
                          <td><a href="/admin/V-Room/Order/Details/{{$encrypted_id}}">{{ $item->created_at->format('F d, Y') }}</a></td>
                          <td><a href="/admin/V-Room/Order/Details/{{$encrypted_id}}"><i class="bi bi-eye-fill"></i></a></td>
                      @elseif ($item instanceof App\Models\After_sales_order)
                          <td style="background-color: rgb(119, 93, 208); color: white;"><a href="{{url('admin/After/Sales/Services')}}">@lang('public.After_Sales_Service')</a></td>
                          <td><a href="/admin/Service/Order/Details/{{$encrypted_id}}">{{ $item->created_at->format('F d, Y') }}</a></td>
                          <td><a href="/admin/Service/Order/Details/{{$encrypted_id}}"><i class="bi bi-eye-fill"></i></a></td>
                        @elseif ($item instanceof App\Models\Confeg_order)
                          <td style="background-color: rgb(119, 93, 208); color: white;"><a href="{{url('admin/Confegrations/Order/Data')}}">@lang('public.Confegration_Order')</a></td>
                          <td><a href="/admin/Confegration/Order/Details/{{$encrypted_id}}">{{ $item->created_at->format('F d, Y') }}</a></td>
                          <td><a href="/admin/Confegration/Order/Details/{{$encrypted_id}}"><i class="bi bi-eye-fill"></i></a></td>
                      @endif
                  </tr>
                    @endforeach
                  </tbody>
                </table>

              </div>

            </div>
          </div><!-- End Recent Sales -->

          <!-- Top Selling -->
          <div class="col-12">
  <div class="card top-selling overflow-auto">
    <div class="card-body pb-0">
      <h5 class="card-title"><a href="{{url('/admin/top/selling/report')}}" style="text-decoration: underline;">@lang('public.Top_Selling')</a> <span>| @lang('public.This_Month')</span></h5>
      <table class="table table-borderless">
        <thead>
          <tr>
            <th scope="col">@lang('public.Preview')</th>
            <th scope="col">@lang('public.Product')</th>
            <th scope="col">@lang('public.Price')</th>
          
            <th scope="col">@lang('public.Number_of_Orders_For_This_Car')</th>
          </tr>
        </thead>
        <tbody>
        @foreach ($topSellingCars as $carData)
    @php
        $car = App\Models\cars_info::find($carData['car_id']);
        $ordersCount = $carData['count'];
        $encrypted_car_id = Crypt::encryptString($car->id);
    @endphp
    <tr>
        <th scope="row">
            <a href="#"><img src="{{asset('/cars_images/'.$car->image)}}" alt=""></a>
        </th>
        <td>
            <a href="/admin/car/info/{{$encrypted_car_id}}" class="text-primary fw-bold">{{ $car->name }}</a>
        </td>
        <td>${{ $car->price }}</td>
        <td>{{ $ordersCount }}</td>
    </tr>
@endforeach
        </tbody>
      </table>

    </div>
  </div>
</div>
          <!-- End Top Selling -->

        </div>
      </div><!-- End Left side columns -->

      <!-- Right side columns -->
      <div class="col-lg-4">


        <!-- Website Traffic -->
        <div class="card">
    <div class="filter">
        <!-- Dropdown code -->
    </div>

    <div class="card-body pb-0">
        <h5 class="card-title">@lang('public.Website_Traffic') <span> | @lang('public.Today')</span></h5>

        <div id="trafficChart" style="min-height: 400px;" class="echart"></div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const newCustomers = {!! $newCustomers !!}; // Retrieve the number of new customers
                const emailsSent = {!! $emailsSent !!}; // Retrieve the number of emails sent

                const chartData = [
                   
                    {
                        value: emailsSent, // Use the variable for emails sent
                        name: 'Email'
                    },
                      
               
                  
                ];

                // Add a new data entry for new customers
                chartData.unshift({
                    value: newCustomers,
                    name: 'New Customers'
                });

                echarts.init(document.querySelector("#trafficChart")).setOption({
                    tooltip: {
                        trigger: 'item'
                    },
                    legend: {
                        top: '5%',
                        left: 'center'
                    },
                    series: [
                        {
                            name: 'Access From',
                            type: 'pie',
                            radius: ['40%', '70%'],
                            avoidLabelOverlap: false,
                            label: {
                                show: false,
                                position: 'center'
                            },
                            emphasis: {
                                label: {
                                    show: true,
                                    fontSize: '18',
                                    fontWeight: 'bold'
                                }
                            },
                            labelLine: {
                                show: false
                            },
                            data: chartData // Use the modified chart data
                        }
                    ]
                });
            });
        </script>

    </div>
</div>
        <!-- End Website Traffic -->

        <!-- News & Updates Traffic -->
        <div class="card" id="mail">
          <div class="card-body pb-0">
            <h5 class="card-title">@lang('public.Mail') <span>| @lang('public.Today')</span></h5>

            <div class="">
              @foreach($mails as $item)
              <div class="post-item clearfix">
                <h5><a href="https://mail.google.com/mail/u/0/"><span style="color: green;">@lang('public.Email'):</span>{{$item->email}}</a></h5>
                <h4><span style="color: blue;">@lang('public.Subject'):</span>{{$item->subject}}</h4>
                <p><span style="color: blue;">@lang('public.Message'):</span>{{$item->message}}</p>
              </div>
              @endforeach
            </div><!-- End sidebar recent posts-->

          </div>
        </div><!-- End News & Updates -->

      </div><!-- End Right side columns -->

    </div>
  </section>

</main>
@endsection