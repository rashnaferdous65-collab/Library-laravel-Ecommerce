 <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Dashboard</h2>
          </div>
        </div>
        <section class="no-padding-top no-padding-bottom">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-4 col-md-3 ">
                <div class="statistic-block block">
                  <div class="progress-details d-flex align-items-end justify-content-between">
                    <div class="title">
                      <div class="icon"><i class="icon-user-1"></i></div><strong>Total Users</strong>
                    </div>
                    <div class="number dashtext-1">{{$user}}</div>
                  </div>
                  <div class="progress progress-template">
                    <div role="progressbar" style="width: 30%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-1"></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-3 ">
                <div class="statistic-block block">
                  <div class="progress-details d-flex align-items-end justify-content-between">
                    <div class="title">
                      <div class="icon"><i class="icon-contract"></i></div><strong>Total Book</strong>
                    </div>
                    <div class="number dashtext-2">{{$book}}</div>
                  </div>
                  <div class="progress progress-template">
                    <div role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-2"></div>
                  </div>
                </div>
              </div>
             <div class="col-lg-4 col-md-3">
                <div class="statistic-block block">
                  <div class="progress-details d-flex align-items-end justify-content-between">
                    <div class="title">
                      <div class="icon"><i class="icon-paper-and-pencil"></i></div><strong>Borrowed Book</strong>
                    </div>
                    <div class="number dashtext-3">{{$borrow}}</div>
                  </div>
                  <div class="progress progress-template">
                    <div role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-3"></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-3">
                <div class="statistic-block block">
                  <div class="progress-details d-flex align-items-end justify-content-between">
                    <div class="title">
                      <div class="icon"><i class="icon-paper-and-pencil"></i></div><strong>Total Library Card Apply</strong>
                    </div>
                    <div class="number dashtext-3">{{$create}}</div>
                  </div>
                  <div class="progress progress-template">
                    <div role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-3"></div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-sm-3">
                <div class="statistic-block block">
                  <div class="progress-details d-flex align-items-end justify-content-between">
                    <div class="title">
                      <div class="icon"><i class="icon-writing-whiteboard"></i></div><strong>Returned Books</strong>
                    </div>
                    <div class="number dashtext-4">{{$returned}}</div>
                  </div>
                  <div class="progress progress-template">
                    <div role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-4"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <section class="no-padding-bottom">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-4">
                <div class="bar-chart block no-margin-bottom">
                  <canvas id="barChartExample1"></canvas>
                </div>
                <div class="bar-chart block">
                  <canvas id="barChartExample2"></canvas>
                </div>
              </div>
              <div class="col-lg-8">
                <div class="line-cahrt block">
                  <canvas id="lineCahrt"></canvas>
                </div>
              </div>
            </div>
          </div>
        </section>
        <section class="no-padding-bottom">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-6">
                <div class="stats-2-block block d-flex">
                  <div class="stats-2 d-flex">
                    <div class="stats-2-arrow low"><i class="fa fa-caret-down"></i></div>
                    <div class="stats-2-content"><strong class="d-block">5.657</strong><span class="d-block">Standard Scans</span>
                      <div class="progress progress-template progress-small">
                        <div role="progressbar" style="width: 60%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template progress-bar-small dashbg-2"></div>
                      </div>
                    </div>
                  </div>
                  <div class="stats-2 d-flex">
                    <div class="stats-2-arrow height"><i class="fa fa-caret-up"></i></div>
                    <div class="stats-2-content"><strong class="d-block">3.1459</strong><span class="d-block">Team Scans</span>
                      <div class="progress progress-template progress-small">
                        <div role="progressbar" style="width: 35%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template progress-bar-small dashbg-3"></div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="stats-3-block block d-flex">
                  <div class="stats-3"><strong class="d-block">745</strong><span class="d-block">Total requests</span>
                    <div class="progress progress-template progress-small">
                      <div role="progressbar" style="width: 35%;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template progress-bar-small dashbg-1"></div>
                    </div>
                  </div>
                  <div class="stats-3 d-flex justify-content-between text-center">
                    <div class="item"><strong class="d-block strong-sm">4.124</strong><span class="d-block span-sm">Threats</span>
                      <div class="line"></div><small>+246</small>
                    </div>
                    <div class="item"><strong class="d-block strong-sm">2.147</strong><span class="d-block span-sm">Neutral</span>
                      <div class="line"></div><small>+416</small>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="drills-chart block">
                  <canvas id="lineChart1"></canvas>
                </div>
              </div>
            </div>
          </div>
        </section>
        <section class="no-padding-bottom">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-4">
                <div class="user-block block text-center">
                  <div class="avatar"><img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                    <div class="order dashbg-2">1st</div>
                  </div><a href="#" class="user-title">
                    <h3 class="h5">Richard Nevoreski</h3><span>@richardnevo</span></a>
                  <div class="contributions">950 Contributions</div>
                  <div class="details d-flex">
                    <div class="item"><i class="icon-info"></i><strong>150</strong></div>
                    <div class="item"><i class="fa fa-gg"></i><strong>340</strong></div>
                    <div class="item"><i class="icon-flow-branch"></i><strong>460</strong></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="user-block block text-center">
                  <div class="avatar"><img src="img/avatar-4.jpg" alt="..." class="img-fluid">
                    <div class="order dashbg-1">2nd</div>
                  </div><a href="#" class="user-title">
                    <h3 class="h5">Samuel Watson</h3><span>@samwatson</span></a>
                  <div class="contributions">772 Contributions</div>
                  <div class="details d-flex">
                    <div class="item"><i class="icon-info"></i><strong>80</strong></div>
                    <div class="item"><i class="fa fa-gg"></i><strong>420</strong></div>
                    <div class="item"><i class="icon-flow-branch"></i><strong>272</strong></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="user-block block text-center">
                  <div class="avatar"><img src="img/avatar-6.jpg" alt="..." class="img-fluid">
                    <div class="order dashbg-4">3rd</div>
                  </div><a href="#" class="user-title">
                    <h3 class="h5">Sebastian Wood</h3><span>@sebastian</span></a>
                  <div class="contributions">620 Contributions</div>
                  <div class="details d-flex">
                    <div class="item"><i class="icon-info"></i><strong>150</strong></div>
                    <div class="item"><i class="fa fa-gg"></i><strong>280</strong></div>
                    <div class="item"><i class="icon-flow-branch"></i><strong>190</strong></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="public-user-block block">
              <div class="row d-flex align-items-center">                   
                <div class="col-lg-4 d-flex align-items-center">
                  <div class="order">4th</div>
                  <div class="avatar"> <img src="img/avatar-1.jpg" alt="..." class="img-fluid"></div><a href="#" class="name"><strong class="d-block">Tomas Hecktor</strong><span class="d-block">@tomhecktor</span></a>
                </div>
                <div class="col-lg-4 text-center">
                  <div class="contributions">410 Contributions</div>
                </div>
                <div class="col-lg-4">
                  <div class="details d-flex">
                    <div class="item"><i class="icon-info"></i><strong>110</strong></div>
                    <div class="item"><i class="fa fa-gg"></i><strong>200</strong></div>
                    <div class="item"><i class="icon-flow-branch"></i><strong>100</strong></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="public-user-block block">
              <div class="row d-flex align-items-center">                   
                <div class="col-lg-4 d-flex align-items-center">
                  <div class="order">5th</div>
                  <div class="avatar"> <img src="img/avatar-2.jpg" alt="..." class="img-fluid"></div><a href="#" class="name"><strong class="d-block">Alexander Shelby</strong><span class="d-block">@alexshelby</span></a>
                </div>
                <div class="col-lg-4 text-center">
                  <div class="contributions">320 Contributions</div>
                </div>
                <div class="col-lg-4">
                  <div class="details d-flex">
                    <div class="item"><i class="icon-info"></i><strong>150</strong></div>
                    <div class="item"><i class="fa fa-gg"></i><strong>120</strong></div>
                    <div class="item"><i class="icon-flow-branch"></i><strong>50</strong></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="public-user-block block">
              <div class="row d-flex align-items-center">                   
                <div class="col-lg-4 d-flex align-items-center">
                  <div class="order">6th</div>
                  <div class="avatar"> <img src="img/avatar-6.jpg" alt="..." class="img-fluid"></div><a href="#" class="name"><strong class="d-block">Arther Kooper</strong><span class="d-block">@artherkooper</span></a>
                </div>
                <div class="col-lg-4 text-center">
                  <div class="contributions">170 Contributions</div>
                </div>
                <div class="col-lg-4">
                  <div class="details d-flex">
                    <div class="item"><i class="icon-info"></i><strong>60</strong></div>
                    <div class="item"><i class="fa fa-gg"></i><strong>70</strong></div>
                    <div class="item"><i class="icon-flow-branch"></i><strong>40</strong></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!--Section start-->
       @php
    $statistics = [
        [
            'title' => 'Sales Difference',
            'subtitle' => 'Monthly sales overview',
            'amount' => '$740',
            'amount_class' => 'dashtext-3',
            'month' => 'May 2017',
            'sales' => '320 Sales',
            'chart' => 'salesBarChart1',
            'column' => 4,
            'chart_column' => 7,
            'text_column' => 5
        ],
        [
            'title' => 'Visit Statistics',
            'subtitle' => 'Website visitor overview',
            'amount' => '$457',
            'amount_class' => 'dashtext-1',
            'month' => 'May 2017',
            'sales' => '210 Sales',
            'chart' => 'visitPieChart',
            'column' => 4,
            'chart_column' => 8,
            'text_column' => 4
        ],
        [
            'title' => 'Sales Activities',
            'subtitle' => 'Current sales performance',
            'amount' => '80%',
            'amount_class' => 'dashtext-2',
            'month' => 'May 2017',
            'sales' => '+35 Sales',
            'chart' => 'salesBarChart2',
            'column' => 4,
            'chart_column' => 7,
            'text_column' => 5
        ]
    ];
@endphp

<section class="margin-bottom-sm">
    <div class="container-fluid">
        <div class="row d-flex align-items-stretch">

            @foreach($statistics as $stat)
                <div class="col-lg-{{ $stat['column'] }}">
                    <div class="stats-with-chart-1 block">

                        <div class="title">
                            <strong class="d-block">{{ $stat['title'] }}</strong>
                            <span class="d-block">{{ $stat['subtitle'] }}</span>
                        </div>

                        <div class="row d-flex align-items-end justify-content-between">

                            <div class="col-{{ $stat['text_column'] }}">
                                <div class="text">
                                    <strong class="d-block {{ $stat['amount_class'] }}">
                                        {{ $stat['amount'] }}
                                    </strong>

                                    <span class="d-block">{{ $stat['month'] }}</span>

                                    <small class="d-block">{{ $stat['sales'] }}</small>
                                </div>
                            </div>

                            <div class="col-{{ $stat['chart_column'] }}">
                                <div class="bar-chart chart">
                                    <canvas id="{{ $stat['chart'] }}"></canvas>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>


@php
    $tasks = [
        'Complete book information',
        'Review pending requests',
        'Update available books',
        'Check borrowed books',
        'Manage library members',
        'Prepare monthly report'
    ];

    $completedTasks = [1];
@endphp

<section class="no-padding-bottom">
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-6">
                <div class="checklist-block block">

                    <div class="title">
                        <strong>To Do List</strong>
                    </div>

                    <div class="checklist">

                        @foreach($tasks as $index => $task)
                            <div class="item d-flex align-items-center">

                                <input
                                    type="checkbox"
                                    id="task-{{ $index }}"
                                    name="tasks[]"
                                    value="{{ $index }}"
                                    class="checkbox-template"
                                    {{ in_array($index, $completedTasks) ? 'checked' : '' }}
                                >

                                <label for="task-{{ $index }}">
                                    {{ $task }}
                                </label>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>


            @php
                $messages = [
                    [
                        'name' => 'Nadia Halsey',
                        'message' => 'Your book request has been received.',
                        'time' => '9:30am',
                        'avatar' => 'img/avatar-3.jpg',
                        'status' => 'online'
                    ],
                    [
                        'name' => 'Peter Ramsy',
                        'message' => 'Please check the latest updates.',
                        'time' => '7:40am',
                        'avatar' => 'img/avatar-2.jpg',
                        'status' => 'away'
                    ],
                    [
                        'name' => 'Sam Kaheil',
                        'message' => 'A new book has been added.',
                        'time' => '6:55am',
                        'avatar' => 'img/avatar-1.jpg',
                        'status' => 'busy'
                    ],
                    [
                        'name' => 'Sara Wood',
                        'message' => 'Thank you for your response.',
                        'time' => '10:30pm',
                        'avatar' => 'img/avatar-5.jpg',
                        'status' => 'offline'
                    ],
                    [
                        'name' => 'Nader Magdy',
                        'message' => 'Please review my information.',
                        'time' => '9:47pm',
                        'avatar' => 'img/avatar-1.jpg',
                        'status' => 'online'
                    ]
                ];
            @endphp

            <div class="col-lg-6">
                <div class="messages-block block">

                    <div class="title">
                        <strong>New Messages</strong>
                    </div>

                    <div class="messages">

                        @forelse($messages as $message)

                            <a href="#" class="message d-flex align-items-center">

                                <div class="profile">

                                    <img
                                        src="{{ asset($message['avatar']) }}"
                                        alt="{{ $message['name'] }}"
                                        class="img-fluid"
                                    >

                                    <div class="status {{ $message['status'] }}"></div>

                                </div>

                                <div class="content">

                                    <strong class="d-block">
                                        {{ $message['name'] }}
                                    </strong>

                                    <span class="d-block">
                                        {{ $message['message'] }}
                                    </span>

                                    <small class="date d-block">
                                        {{ $message['time'] }}
                                    </small>

                                </div>

                            </a>

                        @empty

                            <p>No new messages available.</p>

                        @endforelse

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
          <!--Section end-->
        <section>
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-4">
                <div class="stats-with-chart-2 block">
                  <div class="title"><strong class="d-block">Credit Sales</strong><span class="d-block">Lorem ipsum dolor sit</span></div>
                  <div class="piechart chart">
                    <canvas id="pieChartHome1"></canvas>
                    <div class="text"><strong class="d-block">$2.145</strong><span class="d-block">Sales</span></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="stats-with-chart-2 block">
                  <div class="title"><strong class="d-block">Channel Sales</strong><span class="d-block">Lorem ipsum dolor sit</span></div>
                  <div class="piechart chart">
                    <canvas id="pieChartHome2"></canvas>
                    <div class="text"><strong class="d-block">$7.784</strong><span class="d-block">Sales</span></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="stats-with-chart-2 block">
                  <div class="title"><strong class="d-block">Direct Sales</strong><span class="d-block">Lorem ipsum dolor sit</span></div>
                  <div class="piechart chart">
                    <canvas id="pieChartHome3"></canvas>
                    <div class="text"><strong class="d-block">$4.957</strong><span class="d-block">Sales</span></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        </section>